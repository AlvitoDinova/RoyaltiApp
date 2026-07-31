<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComposerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $composerId = $this->route('composer')?->id ?? $this->route('composer');

        return [
            'full_name'           => ['required', 'string', 'max:100'],
            'stage_name'          => ['nullable', 'string', 'max:100'],
            'email'               => ['nullable', 'email', 'max:100'],
            'phone'               => ['required', 'string', 'max:20', Rule::unique('composers', 'phone')->ignore($composerId)],
            'address'             => ['nullable', 'string'],
            'city'                => ['nullable', 'string', 'max:100'],
            'country'             => ['required', 'string', 'max:100'],
            'bank_name'           => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_holder' => ['nullable', 'string', 'max:100'],
            'photo'               => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'status'              => ['required', 'in:Active,Inactive'],
            'notes'               => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama composer wajib diisi.',
            'full_name.max'      => 'Nama composer maksimal 100 karakter.',
            'phone.required'     => 'Nomor telepon wajib diisi.',
            'phone.unique'       => 'Nomor telepon sudah terdaftar pada sistem.',
            'email.email'        => 'Format email tidak valid.',
            'photo.image'        => 'File photo harus berupa gambar.',
            'photo.max'          => 'Ukuran foto maksimal 2MB.',
            'status.required'    => 'Status wajib dipilih.',
        ];
    }
}
