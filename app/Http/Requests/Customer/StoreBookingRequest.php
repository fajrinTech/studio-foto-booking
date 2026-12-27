<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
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
            'package_id' => ['required', 'integer', Rule::exists('packages', 'id')->where('is_active', true)],
            'photographer_id' => ['required', 'integer', Rule::exists('photographers', 'id')->where('is_active', true)],
            'shoot_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shoot_date.after_or_equal' => 'Tanggal pemotretan minimal hari ini.',
            'start_time.date_format' => 'Format jam mulai harus JJ:MM (contoh 09:00).',
            'package_id.exists' => 'Paket yang dipilih tidak tersedia.',
            'photographer_id.exists' => 'Fotografer yang dipilih tidak tersedia.',
        ];
    }
}
