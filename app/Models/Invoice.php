<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'composer_id',
        'invoice_number',
        'amount',
        'issue_date',
        'due_date',
        'status',
    ];

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(Royalty::class);
    }
}
