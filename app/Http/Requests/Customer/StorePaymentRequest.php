<?php

namespace App\Http\Requests\Customer;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in([Payment::TYPE_DP, Payment::TYPE_FINAL])],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'proof.mimes' => 'Bukti transfer harus berupa JPG, PNG, WEBP, atau PDF.',
            'proof.max' => 'Ukuran berkas maksimal 4 MB.',
        ];
    }
}
