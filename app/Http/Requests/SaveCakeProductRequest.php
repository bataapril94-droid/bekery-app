<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCakeProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['cake_flavor', 'cake_size'] as $field) {
            $value = $this->input($field);

            if (is_string($value)) {
                $normalized[$field] = trim(strip_tags($value));
            }
        }

        $this->merge($normalized);
    }

    public function rules(): array
    {
        return [
            'cake_flavor' => ['required', 'string', 'max:255'],
            'cake_size' => ['required', 'string', 'max:255'],
            'base_price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
        ];
    }
}
