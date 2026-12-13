<?php

namespace App\Http\Controllers;

use App\Models\OrderPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderPaymentController extends Controller
{
    public function verify(OrderPayment $orderPayment): RedirectResponse
    {
        DB::transaction(function () use ($orderPayment) {
            $payment = OrderPayment::query()
                ->whereKey($orderPayment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->payment_status === 'verified') {
                return;
            }

            if ($payment->payment_status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment cannot be verified.',
                ]);
            }

            $payment->update([
                'payment_amount' => $payment->total_deposit,
                'payment_date' => now()->toDateString(),
                'payment_status' => 'verified',
            ]);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Payment was manually verified.');
    }
}
