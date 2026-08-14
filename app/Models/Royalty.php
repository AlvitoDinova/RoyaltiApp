<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Royalty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'royalty_number',
        'song_asset_id',
        'composer_id',
        'contract_id',
        'invoice_id',
        'gross_amount',
        'net_amount',
        'platform',
        'platform_fee',
        'royalty_percentage',
        'royalty_amount',
        'earned_date',
        'period_start',
        'period_end',
        'status',
        'notes',
    ];

    protected $casts = [
        'earned_date'       => 'date',
        'period_start'      => 'date',
        'period_end'        => 'date',
        'gross_amount'      => 'decimal:2',
        'net_amount'        => 'decimal:2',
        'platform_fee'      => 'decimal:2',
        'royalty_percentage' => 'decimal:2',
        'royalty_amount'    => 'decimal:2',
    ];

    /**
     * Auto-generate royalty_number and calculate royalty_amount on creation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($royalty) {
            // Auto-generate ROY-YYYY-XXXX
            if (empty($royalty->royalty_number)) {
                $year      = now()->year;
                $latestId  = static::withTrashed()->max('id') ?? 0;
                $royalty->royalty_number = sprintf('ROY-%d-%04d', $year, $latestId + 1);
            }

            // Auto-calculate
            static::calculateAmounts($royalty);
        });

        static::updating(function ($royalty) {
            static::calculateAmounts($royalty);
        });
    }

    /**
     * Calculate net_amount and royalty_amount from inputs.
     */
    private static function calculateAmounts($royalty): void
    {
        $gross      = (float) ($royalty->gross_amount ?? 0);
        $fee        = (float) ($royalty->platform_fee ?? 0);
        $percentage = (float) ($royalty->royalty_percentage ?? 0);

        $royalty->net_amount    = max(0, $gross - $fee);
        $royalty->royalty_amount = max(0, $royalty->net_amount * ($percentage / 100));
    }

    // ── Relationships ──

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    public function songAsset(): BelongsTo
    {
        return $this->belongsTo(SongAsset::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    // ── Status ──

    public static function statusOptions(): array
    {
        return ['Pending', 'Waiting Approval', 'Paid', 'Cancelled'];
    }

    // ── Scopes ──

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['Cancelled']);
    }

    /**
     * Search by royalty_number, composer name, asset title, invoice number.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('royalty_number', 'LIKE', "%{$term}%")
              ->orWhere('platform', 'LIKE', "%{$term}%")
              ->orWhereHas('composer', function ($cq) use ($term) {
                  $cq->where('full_name', 'LIKE', "%{$term}%")
                     ->orWhere('stage_name', 'LIKE', "%{$term}%");
              })
              ->orWhereHas('songAsset', function ($aq) use ($term) {
                  $aq->where('title', 'LIKE', "%{$term}%")
                     ->orWhere('asset_code', 'LIKE', "%{$term}%");
              })
              ->orWhereHas('invoice', function ($iq) use ($term) {
                  $iq->where('invoice_number', 'LIKE', "%{$term}%");
              });
        });
    }

    /**
     * Filter by status, composer_id, song_asset_id, period.
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['composer_id'])) {
            $query->where('composer_id', $filters['composer_id']);
        }

        if (!empty($filters['song_asset_id'])) {
            $query->where('song_asset_id', $filters['song_asset_id']);
        }

        if (!empty($filters['period_start'])) {
            $query->whereDate('period_start', '>=', $filters['period_start']);
        }

        if (!empty($filters['period_end'])) {
            $query->whereDate('period_end', '<=', $filters['period_end']);
        }

        return $query;
    }

    /**
     * Sort scope.
     */
    public function scopeSorted($query, ?string $sortBy, ?string $sortDir = 'desc')
    {
        $sortDir = strtolower($sortDir ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return match ($sortBy) {
            'royalty_number' => $query->orderBy('royalty_number', $sortDir),
            'earned_date'    => $query->orderBy('earned_date', $sortDir),
            'royalty_amount' => $query->orderBy('royalty_amount', $sortDir),
            'gross_amount'   => $query->orderBy('gross_amount', $sortDir),
            'status'         => $query->orderBy('status', $sortDir),
            default          => $query->orderBy('created_at', $sortDir),
        };
    }
}
