<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBakeryOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $status = $this->input('order_status');

        if (is_string($status)) {
            $this->merge(['order_status' => trim($status)]);
        }
    }

    public function rules(): array
    {
        return [
            'order_status' => ['required', 'string', Rule::in([
                'pending',
                'confirmed',
                'in_progress',
                'ready_for_pickup',
                'completed',
                'cancelled',
            ])],
        ];
    }
}
