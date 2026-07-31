<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSongAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('song_asset')?->id ?? $this->route('asset')?->id;

        return [
            'title'        => ['required', 'string', 'max:200'],
            'composer_id'  => ['required', 'integer', 'exists:composers,id'],
            'genre'        => ['required', 'string', 'in:Pop,Rock,Jazz,Hip Hop,R&B,Dangdut,Classical,Other'],
            'duration'     => ['required', 'string', 'max:10', 'regex:/^\d{1,3}:\d{2}$/'],
            'release_date' => ['required', 'date'],
            'isrc'         => ['nullable', 'string', 'max:20', Rule::unique('song_assets', 'isrc')->ignore($id)],
            'status'       => ['required', 'in:Active,Inactive'],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Judul lagu wajib diisi.',
            'title.max'             => 'Judul lagu maksimal 200 karakter.',
            'composer_id.required'  => 'Composer wajib dipilih.',
            'composer_id.exists'    => 'Composer tidak ditemukan.',
            'genre.required'        => 'Genre wajib dipilih.',
            'genre.in'              => 'Genre tidak valid.',
            'duration.required'     => 'Durasi lagu wajib diisi.',
            'duration.regex'        => 'Format durasi harus mm:ss (contoh: 3:45 atau 10:02).',
            'release_date.required' => 'Tanggal rilis wajib diisi.',
            'release_date.date'     => 'Format tanggal tidak valid.',
            'isrc.unique'       => 'ISRC Code sudah terdaftar pada sistem.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ];
    }
}
