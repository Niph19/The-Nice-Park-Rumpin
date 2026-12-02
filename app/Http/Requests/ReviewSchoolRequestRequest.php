<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewSchoolRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['petugas', 'admin'], true)
            && $this->user()->is_active;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['ditinjau', 'perlu_revisi', 'disetujui', 'ditolak'])],
            'note' => [
                Rule::requiredIf(in_array($this->input('status'), ['perlu_revisi', 'ditolak'], true)),
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }
}
