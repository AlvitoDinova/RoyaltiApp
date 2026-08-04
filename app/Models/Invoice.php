<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'composer_id',
        'contract_id',
        'issue_date',
        'due_date',
        'amount',
        'ppn',
        'pph',
        'grand_total',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'due_date'    => 'date',
        'amount'      => 'decimal:2',
        'ppn'         => 'decimal:2',
        'pph'         => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Auto-generate sequential invoice_number on creation (e.g. INV-2026-0001).
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $year = now()->year;
                $latestId = static::withTrashed()->max('id') ?? 0;
                $nextNumber = $latestId + 1;
                $invoice->invoice_number = sprintf('INV-%d-%04d', $year, $nextNumber);
            }

            // Auto-calculate grand_total if not explicitly set
            if (empty($invoice->grand_total)) {
                $amount = (float) ($invoice->amount ?? 0);
                $ppn    = (float) ($invoice->ppn ?? 0);
                $pph    = (float) ($invoice->pph ?? 0);
                $invoice->grand_total = max(0, $amount + $ppn - $pph);
            }
        });

        static::updating(function ($invoice) {
            // Auto-recalculate grand_total on update
            $amount = (float) ($invoice->amount ?? 0);
            $ppn    = (float) ($invoice->ppn ?? 0);
            $pph    = (float) ($invoice->pph ?? 0);
            $invoice->grand_total = max(0, $amount + $ppn - $pph);
        });
    }

    /**
     * Relationship: Invoice belongs to a Composer.
     */
    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    /**
     * Relationship: Invoice belongs to a Contract.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    /**
     * Status options list.
     */
    public static function statusOptions(): array
    {
        return ['Draft', 'Unpaid', 'Paid', 'Cancelled'];
    }

    /**
     * Search scope: Invoice Number, Composer Name, Contract Number.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('invoice_number', 'LIKE', "%{$term}%")
              ->orWhereHas('composer', function ($compQ) use ($term) {
                  $compQ->where('full_name', 'LIKE', "%{$term}%")
                        ->orWhere('stage_name', 'LIKE', "%{$term}%")
                        ->orWhere('composer_code', 'LIKE', "%{$term}%");
              })
              ->orWhereHas('contract', function ($ctrQ) use ($term) {
                  $ctrQ->where('contract_number', 'LIKE', "%{$term}%");
              });
        });
    }

    /**
     * Filter scope: status, composer_id, issue_start, issue_end, due_start, due_end.
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['composer_id'])) {
            $query->where('composer_id', $filters['composer_id']);
        }

        if (!empty($filters['issue_start'])) {
            $query->whereDate('issue_date', '>=', $filters['issue_start']);
        }

        if (!empty($filters['issue_end'])) {
            $query->whereDate('issue_date', '<=', $filters['issue_end']);
        }

        if (!empty($filters['due_start'])) {
            $query->whereDate('due_date', '>=', $filters['due_start']);
        }

        if (!empty($filters['due_end'])) {
            $query->whereDate('due_date', '<=', $filters['due_end']);
        }

        return $query;
    }

    /**
     * Sorted scope.
     */
    public function scopeSorted($query, ?string $sortBy, ?string $sortDir = 'desc')
    {
        $sortDir = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';

        return match ($sortBy) {
            'invoice_number' => $query->orderBy('invoice_number', $sortDir),
            'issue_date'     => $query->orderBy('issue_date', $sortDir),
            'due_date'       => $query->orderBy('due_date', $sortDir),
            'amount'         => $query->orderBy('amount', $sortDir),
            'grand_total'    => $query->orderBy('grand_total', $sortDir),
            'status'         => $query->orderBy('status', $sortDir),
            default          => $query->orderBy('created_at', $sortDir),
        };
    }
}
