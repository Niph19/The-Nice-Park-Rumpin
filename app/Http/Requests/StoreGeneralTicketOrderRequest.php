<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGeneralTicketOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pengunjung' && $this->user()->is_active;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
