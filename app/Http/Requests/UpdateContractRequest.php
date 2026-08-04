<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContractRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('contract')?->id;

        return [
            'contract_number'    => ['required', 'string', 'max:50', Rule::unique('contracts', 'contract_number')->ignore($id)],
            'composer_id'        => ['required', 'integer', 'exists:composers,id'],
            'asset_id'           => ['required', 'integer', 'exists:song_assets,id'],
            'contract_type'      => ['required', 'in:Exclusive,Non Exclusive,Publishing,Distribution,Licensing,Other'],
            'royalty_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'minimum_guarantee'  => ['nullable', 'numeric', 'min:0'],
            'start_date'         => ['required', 'date'],
            'end_date'           => ['required', 'date', 'after_or_equal:start_date'],
            'status'             => ['required', 'in:Draft,Active,Expired,Terminated'],
            'notes'              => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'contract_number.required'    => 'Nomor kontrak wajib diisi.',
            'contract_number.unique'      => 'Nomor kontrak sudah terdaftar.',
            'composer_id.required'        => 'Composer wajib dipilih.',
            'composer_id.exists'          => 'Composer tidak ditemukan.',
            'asset_id.required'           => 'Asset lagu wajib dipilih.',
            'asset_id.exists'             => 'Asset lagu tidak ditemukan.',
            'contract_type.required'      => 'Tipe kontrak wajib dipilih.',
            'contract_type.in'            => 'Tipe kontrak tidak valid.',
            'royalty_percentage.required' => 'Persentase royalti wajib diisi.',
            'royalty_percentage.numeric'  => 'Persentase royalti harus berupa angka.',
            'royalty_percentage.min'      => 'Persentase royalti tidak boleh kurang dari 0.',
            'royalty_percentage.max'      => 'Persentase royalti tidak boleh melebihi 100.',
            'start_date.required'         => 'Tanggal mulai wajib diisi.',
            'end_date.required'           => 'Tanggal berakhir wajib diisi.',
            'end_date.after_or_equal'     => 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.',
            'status.required'             => 'Status wajib dipilih.',
            'status.in'                   => 'Status tidak valid.',
        ];
    }
}
