<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'module',
        'action',
        'description',
        'ip_address',
        'user_agent',
    ];

    /**
     * Relationship: Belongs to User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record an activity log entry automatically.
     */
    public static function record(string $module, string $action, string $description, ?int $userId = null): self
    {
        return static::create([
            'user_id'     => $userId ?? auth()->id(),
            'module'      => $module,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
        ]);
    }

    /**
     * Search scope: description, module, action, IP.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('description', 'LIKE', "%{$term}%")
              ->orWhere('module', 'LIKE', "%{$term}%")
              ->orWhere('action', 'LIKE', "%{$term}%")
              ->orWhere('ip_address', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Filter scope.
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['date_start'])) {
            $query->whereDate('created_at', '>=', $filters['date_start']);
        }

        if (!empty($filters['date_end'])) {
            $query->whereDate('created_at', '<=', $filters['date_end']);
        }

        return $query;
    }
}
