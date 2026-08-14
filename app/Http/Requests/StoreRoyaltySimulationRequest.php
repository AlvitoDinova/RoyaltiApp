<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoyaltySimulationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'composer_id'             => ['required', 'integer', 'exists:composers,id'],
            'song_asset_id'           => ['required', 'integer', 'exists:song_assets,id'],
            'contract_id'             => ['nullable', 'integer', 'exists:contracts,id'],
            'platform'                => ['required', 'string', 'max:100'],
            'gross_amount'            => ['required', 'numeric', 'min:0'],
            'platform_fee_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'royalty_percentage'      => ['required', 'numeric', 'min:0', 'max:100'],
            'simulation_date'         => ['required', 'date'],
            'notes'                   => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'composer_id.required'             => 'Composer wajib dipilih.',
            'composer_id.exists'               => 'Composer tidak ditemukan.',
            'song_asset_id.required'           => 'Asset lagu wajib dipilih.',
            'song_asset_id.exists'             => 'Asset lagu tidak ditemukan.',
            'contract_id.exists'               => 'Kontrak tidak ditemukan.',
            'platform.required'                => 'Platform wajib dipilih.',
            'gross_amount.required'            => 'Gross revenue wajib diisi.',
            'gross_amount.numeric'             => 'Gross revenue harus berupa angka.',
            'gross_amount.min'                 => 'Gross revenue minimal 0.',
            'platform_fee_percentage.required' => 'Platform fee % wajib diisi.',
            'platform_fee_percentage.numeric'  => 'Platform fee % harus berupa angka.',
            'platform_fee_percentage.min'      => 'Platform fee % minimal 0.',
            'platform_fee_percentage.max'      => 'Platform fee % maksimal 100.',
            'royalty_percentage.required'      => 'Persentase royalti % wajib diisi.',
            'royalty_percentage.numeric'       => 'Persentase royalti % harus berupa angka.',
            'royalty_percentage.min'           => 'Persentase royalti % minimal 0.',
            'royalty_percentage.max'           => 'Persentase royalti % maksimal 100.',
            'simulation_date.required'         => 'Tanggal simulasi wajib diisi.',
        ];
    }
}
