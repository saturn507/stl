<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hold extends Model
{
    public const HELD = 'held';
    public const CONFIRMED = 'confirmed';
    public const CANCELLED = 'cancelled';
    protected $fillable = [
        'slot_id',
        'idempotency_key',
        'status'
    ];


    public function slot(): BelongsTo
    {
        return $this->belongsTo(Slot::class, 'slot_id', 'slot_id');
    }
}
