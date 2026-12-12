<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckItem extends Model
{
    protected $fillable = [
        'equipment_id',
        'label',
        'input_type',
        'min_value',
        'max_value',
        'unit',
        'sort_order',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
