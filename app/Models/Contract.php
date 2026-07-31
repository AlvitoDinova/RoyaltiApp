<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'composer_id',
        'contract_number',
        'royalty_rate',
        'start_date',
        'end_date',
        'status',
    ];

    public function composer(): BelongsTo
    {
        return $this->belongsTo(Composer::class);
    }
}
