<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Slot extends Model
{
    public const CACHE_KEY_NAME = 'availability_slots_model';
    protected $primaryKey = 'slot_id';
    protected $keyType = 'int';
    public $timestamps = false;
    protected $fillable = [
        'capacity',
        'remaining'
    ];

    public function hold(): HasMany
    {
        return $this->hasMany(Hold::class, 'slot_id', 'slot_id');
    }

}
