<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Composer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'composer_code',
        'full_name',
        'stage_name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'photo',
        'status',
        'notes',
    ];

    /**
     * Auto-generate sequential composer_code on creation (e.g. CMP-00001).
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($composer) {
            if (empty($composer->composer_code)) {
                $latestId = static::withTrashed()->max('id') ?? 0;
                $nextNumber = $latestId + 1;
                $composer->composer_code = sprintf('CMP-%05d', $nextNumber);
            }
        });
    }

    /**
     * Accessor for Composer Photo URL with UI Avatar fallback.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }

        $name = urlencode($this->stage_name ?: $this->full_name);
        return "https://ui-avatars.com/api/?name={$name}&background=1E4D3D&color=FFFFFF&font-size=0.4";
    }

    /**
     * Accessor for Display Name (Stage Name & Full Name).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->stage_name 
            ? "{$this->stage_name} ({$this->full_name})" 
            : $this->full_name;
    }

    /**
     * Scope for Active Composers.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Scope for Search (Composer Code, Full Name, Stage Name, Phone, Email, Country).
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('composer_code', 'LIKE', "%{$term}%")
              ->orWhere('full_name', 'LIKE', "%{$term}%")
              ->orWhere('stage_name', 'LIKE', "%{$term}%")
              ->orWhere('phone', 'LIKE', "%{$term}%")
              ->orWhere('email', 'LIKE', "%{$term}%")
              ->orWhere('country', 'LIKE', "%{$term}%")
              ->orWhere('city', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Scope for Filters (Status & Country).
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        return $query;
    }

    public function songAssets(): HasMany
    {
        return $this->hasMany(SongAsset::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(Royalty::class);
    }
}
