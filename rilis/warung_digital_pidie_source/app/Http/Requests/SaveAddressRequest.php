<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recipient' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?:\+62|0)[0-9]{8,12}$/'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipient.required' => 'Nama penerima wajib diisi.',
            'recipient.string' => 'Nama penerima harus berupa teks.',
            'recipient.max' => 'Nama penerima maksimal 120 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'phone.regex' => 'Gunakan nomor telepon Indonesia yang valid.',
            'province.required' => 'Provinsi wajib diisi.',
            'province.string' => 'Provinsi harus berupa teks.',
            'province.max' => 'Nama provinsi maksimal 100 karakter.',
            'city.required' => 'Kabupaten/kota wajib diisi.',
            'city.string' => 'Kabupaten/kota harus berupa teks.',
            'city.max' => 'Kabupaten/kota maksimal 100 karakter.',
            'district.required' => 'Kecamatan wajib diisi.',
            'district.string' => 'Kecamatan harus berupa teks.',
            'district.max' => 'Nama kecamatan maksimal 100 karakter.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.string' => 'Alamat lengkap harus berupa teks.',
            'address.max' => 'Alamat lengkap maksimal 1.000 karakter.',
            'postal_code.string' => 'Kode pos harus berupa teks.',
            'postal_code.max' => 'Kode pos maksimal 10 karakter.',
            'is_default.boolean' => 'Pilihan alamat utama tidak valid.',
        ];
    }
}
