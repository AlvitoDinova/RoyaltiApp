<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoyaltyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $royaltyId = $this->route('royalty')?->id ?? $this->route('royalty');

        return [
            'royalty_number'     => ['required', 'string', 'max:50', Rule::unique('royalties', 'royalty_number')->ignore($royaltyId)],
            'composer_id'        => ['required', 'integer', 'exists:composers,id'],
            'song_asset_id'      => ['required', 'integer', 'exists:song_assets,id'],
            'contract_id'        => ['nullable', 'integer', 'exists:contracts,id'],
            'invoice_id'         => ['nullable', 'integer', 'exists:invoices,id'],
            'gross_amount'       => ['required', 'numeric', 'min:0'],
            'platform'           => ['nullable', 'string', 'max:100'],
            'platform_fee'       => ['nullable', 'numeric', 'min:0'],
            'royalty_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'earned_date'        => ['required', 'date'],
            'period_start'       => ['nullable', 'date'],
            'period_end'         => ['nullable', 'date', 'after_or_equal:period_start'],
            'status'             => ['required', 'in:Pending,Waiting Approval,Paid,Cancelled'],
            'notes'              => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'royalty_number.required'     => 'Nomor royalti wajib diisi.',
            'royalty_number.unique'       => 'Nomor royalti sudah terdaftar.',
            'composer_id.required'        => 'Composer wajib dipilih.',
            'song_asset_id.required'      => 'Asset lagu wajib dipilih.',
            'gross_amount.required'       => 'Gross revenue wajib diisi.',
            'royalty_percentage.required' => 'Persentase royalti wajib diisi.',
            'royalty_percentage.max'      => 'Persentase royalti maksimal 100.',
            'earned_date.required'        => 'Tanggal earned wajib diisi.',
            'period_end.after_or_equal'   => 'Periode akhir harus sama atau setelah periode awal.',
            'status.required'             => 'Status wajib dipilih.',
            'status.in'                   => 'Status tidak valid.',
        ];
    }
}
