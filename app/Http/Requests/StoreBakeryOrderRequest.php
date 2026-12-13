<?php

namespace App\Http\Requests;

use App\Services\PickupSlotService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBakeryOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach ([
            'customer_name',
            'contact_phone',
            'custom_inscription',
            'add_on_decorations',
            'special_instructions',
            'payment_reference',
        ] as $field) {
            $value = $this->input($field);

            if (! is_string($value)) {
                continue;
            }

            $value = trim(strip_tags($value));

            if ($field === 'contact_phone' && preg_match('/^\+?[0-9\s()-]+$/', $value)) {
                $value = preg_replace('/[\s()-]/', '', $value);
            }

            $normalized[$field] = $value;
        }

        if (! $this->exists('payment_method') || $this->input('payment_method') === '') {
            $normalized['payment_method'] = 'Cash';
        } elseif (is_string($this->input('payment_method'))) {
            $normalized['payment_method'] = trim($this->input('payment_method'));
        }

        if (! $this->exists('add_on_price')) {
            $normalized['add_on_price'] = 0;
        }

        if (! $this->exists('quantity')) {
            $normalized['quantity'] = 1;
        }

        $this->merge($normalized);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
            'cake_product_id' => ['required', 'integer', 'exists:cake_products,cake_product_id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'custom_inscription' => ['nullable', 'string', 'max:100'],
            'special_instructions' => ['nullable', 'string', 'max:2000'],
            'add_on_decorations' => ['nullable', 'string', Rule::in([
                'Flowers',
                'Chocolate Drip',
                'Fondant Design',
                'Birthday Topper',
            ])],
            'add_on_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:1000000'],
            'total_deposit' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'pickup_datetime' => [
                'required',
                'date_format:Y-m-d\TH:i',
                Rule::in(array_column(app(PickupSlotService::class)->availableSlots(), 'value')),
            ],
            'payment_method' => ['required', 'string', Rule::in([
                'Cash',
                'GCash',
                'Bank Transfer',
            ])],
            'payment_reference' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9][A-Za-z0-9 ._\/-]*$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'contact_phone.regex' => 'Enter an 11-digit mobile number starting with 09.',
            'quantity.integer' => 'Quantity must be a whole number.',
            'quantity.min' => 'Quantity must be at least 1.',
            'quantity.max' => 'Quantity cannot exceed 20.',
            'add_on_decorations.in' => 'Choose one of the listed decoration options.',
            'add_on_price.decimal' => 'The add-on price may have up to two decimal places.',
            'total_deposit.decimal' => 'The deposit may have up to two decimal places.',
            'payment_reference.regex' => 'Enter a valid payment reference.',
            'pickup_datetime.in' => 'Choose an available pickup time.',
        ];
    }
}
