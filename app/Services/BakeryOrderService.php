<?php

namespace App\Services;

use App\Models\BakeryOrder;
use App\Models\CakeProduct;
use App\Models\Customer;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BakeryOrderService
{
    public function __construct(private readonly PickupSlotService $pickupSlotService)
    {
    }

    public function createOrder(array $data): BakeryOrder
    {
        $paymentMethod = $data['payment_method'] ?? 'Cash';
        $rawPhone = $data['contact_phone'] ?? null;
        $phone = is_string($rawPhone) ? trim($rawPhone) : '';

        if (! preg_match('/^09[0-9]{9}$/', $phone)) {
            throw ValidationException::withMessages([
                'contact_phone' => 'Enter an 11-digit mobile number starting with 09.',
            ]);
        }

        if (! is_string($paymentMethod) || ! in_array($paymentMethod, ['Cash', 'GCash', 'Bank Transfer'], true)) {
            throw ValidationException::withMessages([
                'payment_method' => 'Choose a supported payment method.',
            ]);
        }

        $rawAddOnPrice = $data['add_on_price'] ?? 0;
        $rawDeposit = $data['total_deposit'] ?? null;
        $rawQuantity = $data['quantity'] ?? 1;

        if (
            ! is_numeric($rawAddOnPrice)
            || ! is_numeric($rawDeposit)
            || ! is_finite((float) $rawAddOnPrice)
            || ! is_finite((float) $rawDeposit)
            || filter_var($rawQuantity, FILTER_VALIDATE_INT) === false
            || (int) $rawQuantity < 1
            || (int) $rawQuantity > 20
        ) {
            throw ValidationException::withMessages([
                'total_deposit' => 'Enter valid order and deposit amounts.',
            ]);
        }

        $cake = CakeProduct::findOrFail(
            $data['cake_product_id']
        );

        $basePrice = (float) $cake->base_price;
        $addOnPrice = round((float) $rawAddOnPrice, 2);
        $deposit = round((float) $rawDeposit, 2);
        $quantity = (int) $rawQuantity;

        $totalPrice = round(($basePrice + $addOnPrice) * $quantity, 2);

        if ($addOnPrice < 0 || $addOnPrice > 1000000 || $totalPrice > 99999999.99) {
            throw ValidationException::withMessages([
                'add_on_price' => 'The order total is outside the supported price range.',
            ]);
        }

        if ($deposit < $totalPrice * 0.50) {
            throw ValidationException::withMessages([
                'total_deposit' => 'Deposit must be at least 50%.',
            ]);
        }

        if ($deposit > $totalPrice) {
            throw ValidationException::withMessages([
                'total_deposit' => 'Deposit cannot exceed the total price.',
            ]);
        }

        $balance = round($totalPrice - $deposit, 2);
        $pickupDateTime = $data['pickup_datetime'];

        if (! $this->pickupSlotService->isAvailable($pickupDateTime)) {
            throw ValidationException::withMessages([
                'pickup_datetime' => 'That pickup time is no longer available. Choose another slot.',
            ]);
        }

        return DB::transaction(function () use (
            $data,
            $phone,
            $cake,
            $addOnPrice,
            $deposit,
            $balance,
            $paymentMethod,
            $pickupDateTime,
            $quantity
        ) {
            try {
                DB::table('pickup_slot_reservations')->insert([
                    'pickup_datetime' => str_replace('T', ' ', $pickupDateTime).':00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (QueryException $exception) {
                if (! in_array($exception->errorInfo[0] ?? null, ['23000', '23505'], true)) {
                    throw $exception;
                }

                throw ValidationException::withMessages([
                    'pickup_datetime' => 'That pickup time was just booked. Choose another slot.',
                ]);
            }

            $customer = Customer::create([
                'customer_name' => trim($data['customer_name']),
                'contact_phone' => $phone,
            ]);

            $order = BakeryOrder::create([
                'customer_id' => $customer->customer_id,
                'cake_product_id' => $cake->cake_product_id,
                'quantity' => $quantity,
                'pickup_datetime' => str_replace('T', ' ', $pickupDateTime).':00',
            ]);

            DB::table('pickup_slot_reservations')
                ->where('pickup_datetime', str_replace('T', ' ', $pickupDateTime).':00')
                ->update(['order_id' => $order->order_id, 'updated_at' => now()]);

            $order->customization()->create([
                'custom_inscription' => trim(
                    strip_tags($data['custom_inscription'] ?? '')
                ) ?: null,
                'add_on_decorations' => trim(
                    strip_tags($data['add_on_decorations'] ?? '')
                ) ?: null,
                'special_instructions' => trim(
                    strip_tags($data['special_instructions'] ?? '')
                ) ?: null,
                'add_on_price' => $addOnPrice,
            ]);

            $order->payment()->create([
                'payment_amount' => null,
                'payment_date' => null,
                'payment_method' => $paymentMethod,
                'total_deposit' => $deposit,
                'balance_due' => $balance,
                'payment_status' => 'pending',
                'payment_reference' => $data['payment_reference'] ?? null,
            ]);

            return $order;
        });
    }

    public function cancelOrder(BakeryOrder $order): void
    {
        $this->updateStatus($order, 'cancelled');
    }

    public function updateStatus(BakeryOrder $order, string $status): void
    {
        $validStatuses = [
            'pending',
            'confirmed',
            'in_progress',
            'ready_for_pickup',
            'completed',
            'cancelled',
        ];

        if (! in_array($status, $validStatuses, true)) {
            throw ValidationException::withMessages([
                'order_status' => 'Choose a valid order status.',
            ]);
        }

        DB::transaction(function () use ($order, $status) {
            $booking = BakeryOrder::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->order_status === $status) {
                return;
            }

            if (in_array($booking->order_status, ['completed', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'booking' => 'This order is already in a final status.',
                ]);
            }

            if ($status === 'cancelled') {
                if (
                    ! in_array($booking->order_status, ['pending', 'confirmed'], true)
                    || $booking->pickup_datetime->isPast()
                ) {
                    throw ValidationException::withMessages([
                        'booking' => 'This booking can no longer be cancelled.',
                    ]);
                }

                DB::table('pickup_slot_reservations')
                    ->where('order_id', $booking->order_id)
                    ->delete();
            }

            $booking->update(['order_status' => $status]);
        });
    }
}
