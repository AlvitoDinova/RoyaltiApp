<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoyaltySimulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'simulation_number',
        'composer_id',
        'song_asset_id',
        'contract_id',
        'platform',
        'gross_amount',
        'platform_fee_percentage',
        'platform_fee_amount',
        'net_amount',
        'royalty_percentage',
        'estimated_royalty',
        'simulation_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'simulation_date'         => 'date',
        'gross_amount'            => 'decimal:2',
        'platform_fee_percentage' => 'decimal:2',
        'platform_fee_amount'     => 'decimal:2',
        'net_amount'              => 'decimal:2',
        'royalty_percentage'      => 'decimal:2',
        'estimated_royalty'       => 'decimal:2',
    ];

    /**
     * Boot logic for auto SIM-YYYY-XXXX number & financial calculations.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($simulation) {
            if (empty($simulation->simulation_number)) {
                $year     = now()->year;
                $latestId = static::max('id') ?? 0;
                $simulation->simulation_number = sprintf('SIM-%d-%04d', $year, $latestId + 1);
            }

            static::calculateAmounts($simulation);
        });

        static::updating(function ($simulation) {
            static::calculateAmounts($simulation);
        });
    }

    /**
     * Financial calculation logic:
     * Platform Fee Amount = Gross * (Fee % / 100)
     * Net Amount = Gross - Fee Amount
     * Estimated Royalty = Net Amount * (Royalty % / 100)
     */
    private static function calculateAmounts($simulation): void
    {
        $gross      = (float) ($simulation->gross_amount ?? 0);
        $feePct     = (float) ($simulation->platform_fee_percentage ?? 0);
        $royaltyPct = (float) ($simulation->royalty_percentage ?? 0);

        $feeAmount  = max(0, $gross * ($feePct / 100));
        $net        = max(0, $gross - $feeAmount);
        $royalty    = max(0, $net * ($royaltyPct / 100));

        $simulation->platform_fee_amount = $feeAmount;
        $simulation->net_amount         = $net;
        $simulation->estimated_royalty   = $royalty;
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

    // ── Supported Platforms & Default Fee Map ──

    public static function platformDefaultFees(): array
    {
        return [
            'Spotify'     => 15.00,
            'Apple Music' => 20.00,
            'YouTube'     => 30.00,
            'TikTok'      => 25.00,
            'Joox'        => 15.00,
            'Other'       => 0.00,
        ];
    }

    // ── Scopes ──

    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('simulation_number', 'LIKE', "%{$term}%")
              ->orWhere('platform', 'LIKE', "%{$term}%")
              ->orWhereHas('composer', function ($cq) use ($term) {
                  $cq->where('full_name', 'LIKE', "%{$term}%")
                     ->orWhere('stage_name', 'LIKE', "%{$term}%");
              })
              ->orWhereHas('songAsset', function ($sq) use ($term) {
                  $sq->where('title', 'LIKE', "%{$term}%")
                     ->orWhere('asset_code', 'LIKE', "%{$term}%");
              });
        });
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['composer_id'])) {
            $query->where('composer_id', $filters['composer_id']);
        }

        if (!empty($filters['platform'])) {
            $query->where('platform', $filters['platform']);
        }

        if (!empty($filters['date_start'])) {
            $query->whereDate('simulation_date', '>=', $filters['date_start']);
        }

        if (!empty($filters['date_end'])) {
            $query->whereDate('simulation_date', '<=', $filters['date_end']);
        }

        return $query;
    }
}
