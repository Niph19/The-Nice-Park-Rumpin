<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreSchoolRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $schoolRequest = $this->route('schoolRequest');

        return $user?->role === 'pengunjung'
            && $user->is_active
            && (! $schoolRequest || ((int) $schoolRequest->user_id === (int) $user->id && $schoolRequest->status === 'perlu_revisi'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'school_name' => ['required', 'string', 'max:255'],
            'pic_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'min:10', 'max:20'],
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('category', 'paket_sekolah')->where('is_active', true),
            ],
            'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'participant_count' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_phone.min' => 'Nomor kontak minimal 10 karakter.',
            'contact_phone.max' => 'Nomor kontak maksimal 20 karakter.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->has('product_id') || $validator->errors()->has('participant_count')) {
                return;
            }

            $minimum = Product::query()->whereKey($this->integer('product_id'))->value('min_quantity') ?? 1;

            if ($this->integer('participant_count') < $minimum) {
                $validator->errors()->add('participant_count', "Jumlah minimum peserta paket sekolah adalah {$minimum}.");
            }
        }];
    }
}
