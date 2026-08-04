<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('invoice')?->id ?? $this->route('invoice');

        return [
            'invoice_number' => ['required', 'string', 'max:50', Rule::unique('invoices', 'invoice_number')->ignore($id)],
            'composer_id'     => ['required', 'integer', 'exists:composers,id'],
            'contract_id'     => ['nullable', 'integer', 'exists:contracts,id'],
            'issue_date'      => ['required', 'date'],
            'due_date'        => ['required', 'date', 'after_or_equal:issue_date'],
            'amount'          => ['required', 'numeric', 'min:0'],
            'ppn'             => ['nullable', 'numeric', 'min:0'],
            'pph'             => ['nullable', 'numeric', 'min:0'],
            'grand_total'     => ['nullable', 'numeric', 'min:0'],
            'status'          => ['required', 'in:Draft,Unpaid,Paid,Cancelled'],
            'notes'           => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'invoice_number.required'  => 'Nomor invoice wajib diisi.',
            'invoice_number.unique'    => 'Nomor invoice sudah terdaftar.',
            'composer_id.required'      => 'Composer wajib dipilih.',
            'composer_id.exists'        => 'Composer tidak ditemukan.',
            'contract_id.exists'        => 'Kontrak tidak ditemukan.',
            'issue_date.required'       => 'Tanggal invoice wajib diisi.',
            'due_date.required'         => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.after_or_equal'   => 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal invoice.',
            'amount.required'           => 'Nominal invoice wajib diisi.',
            'amount.numeric'            => 'Nominal invoice harus berupa angka.',
            'amount.min'                => 'Nominal invoice tidak boleh kurang dari 0.',
            'ppn.numeric'               => 'PPN harus berupa angka.',
            'pph.numeric'               => 'PPh harus berupa angka.',
            'status.required'           => 'Status wajib dipilih.',
            'status.in'                 => 'Status tidak valid.',
        ];
    }
}
