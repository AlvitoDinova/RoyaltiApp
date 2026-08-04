<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_number',
        'composer_id',
        'asset_id',
        'contract_type',
        'royalty_percentage',
        'minimum_guarantee',
        'start_date',
        'end_date',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date'         => 'date',
        'end_date'           => 'date',
        'royalty_percentage' => 'decimal:2',
        'minimum_guarantee'  => 'decimal:2',
    ];

    // ─── Constants ────────────────────────────────────────────

    public static function contractTypeOptions(): array
    {
        return ['Exclusive', 'Non Exclusive', 'Publishing', 'Distribution', 'Licensing', 'Other'];
    }

    public static function statusOptions(): array
    {
        return ['Draft', 'Active', 'Expired', 'Terminated'];
    }

    // ─── Auto-generate contract_number ────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($contract) {
            if (empty($contract->contract_number)) {
                $year  = now()->year;
                $count = static::withTrashed()
                              ->whereYear('created_at', $year)
                              ->count() + 1;
                $contract->contract_number = sprintf('CTR-%d-%03d', $year, $count);
            }
        });
    }

    // ─── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }
        return $query->where(function ($q) use ($term) {
            $q->where('contract_number', 'LIKE', "%{$term}%")
              ->orWhere('contract_type',  'LIKE', "%{$term}%")
              ->orWhereHas('composer', fn($cq) =>
                  $cq->where('full_name', 'LIKE', "%{$term}%")
                     ->orWhere('stage_name', 'LIKE', "%{$term}%")
              )
              ->orWhereHas('songAsset', fn($aq) =>
                  $aq->where('title', 'LIKE', "%{$term}%")
              );
        });
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['composer_id'])) {
            $query->where('composer_id', $filters['composer_id']);
        }
        if (!empty($filters['contract_type'])) {
            $query->where('contract_type', $filters['contract_type']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        return $query;
    }

    public function scopeSorted($query, ?string $sortBy, ?string $sortDir)
    {
        $allowed = ['contract_number', 'start_date', 'end_date', 'status', 'created_at'];
        $sortBy  = in_array($sortBy, $allowed, true) ? $sortBy : 'created_at';
        $sortDir = in_array(strtolower($sortDir ?? ''), ['asc', 'desc'], true) ? $sortDir : 'desc';
        return $query->orderBy($sortBy, $sortDir);
    }

    // ─── Relationships ────────────────────────────────────────

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    public function songAsset(): BelongsTo
    {
        return $this->belongsTo(SongAsset::class, 'asset_id');
    }

    public function invoices(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
