<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Royalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'song_asset_id',
        'composer_id',
        'invoice_id',
        'gross_amount',
        'net_amount',
        'platform',
        'earned_date',
        'status',
    ];

    public function songAsset(): BelongsTo
    {
        return $this->belongsTo(SongAsset::class);
    }

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
