<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SongAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'song_assets';

    protected $fillable = [
        'asset_code',
        'composer_id',
        'title',
        'isrc',
        'genre',
        'duration',
        'release_date',
        'status',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    /**
     * Auto-generate sequential asset_code on creation (e.g. AST-00001).
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($asset) {
            if (empty($asset->asset_code)) {
                $latestId = static::withTrashed()->max('id') ?? 0;
                $nextNumber = $latestId + 1;
                $asset->asset_code = sprintf('AST-%05d', $nextNumber);
            }
        });
    }

    /**
     * Available genre options (single source of truth).
     */
    public static function genreOptions(): array
    {
        return [
            'Pop', 'Rock', 'Jazz', 'Hip Hop',
            'R&B', 'Dangdut', 'Classical', 'Other',
        ];
    }

    // ─── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Global search by asset_code, title, genre, and composer's full_name / stage_name.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('asset_code', 'LIKE', "%{$term}%")
              ->orWhere('title',      'LIKE', "%{$term}%")
              ->orWhere('genre',      'LIKE', "%{$term}%")
              ->orWhereHas('composer', function ($cq) use ($term) {
                  $cq->where('full_name',  'LIKE', "%{$term}%")
                     ->orWhere('stage_name', 'LIKE', "%{$term}%");
              });
        });
    }

    /**
     * Filter by composer_id, genre, status.
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['composer_id'])) {
            $query->where('composer_id', $filters['composer_id']);
        }

        if (!empty($filters['genre'])) {
            $query->where('genre', $filters['genre']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }

    /**
     * Sortable columns whitelist.
     */
    public function scopeSorted($query, ?string $sortBy, ?string $sortDir)
    {
        $allowed = ['asset_code', 'title', 'release_date', 'created_at', 'genre'];
        $sortBy  = in_array($sortBy, $allowed, true) ? $sortBy : 'created_at';
        $sortDir = in_array(strtolower($sortDir ?? ''), ['asc', 'desc'], true) ? $sortDir : 'desc';

        if ($sortBy === 'composer') {
            return $query->join('composers', 'song_assets.composer_id', '=', 'composers.id')
                         ->orderBy('composers.full_name', $sortDir)
                         ->select('song_assets.*');
        }

        return $query->orderBy($sortBy, $sortDir);
    }

    // ─── Relationships ────────────────────────────────────────

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(Royalty::class);
    }
}
