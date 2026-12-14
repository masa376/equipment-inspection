<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionResult extends Model
{
    protected $fillable = [
        'inspection_id',
        'check_item_id',
        'value',
        'is_ok',
    ];


    protected function casts(): array
    {
        return ['is_ok' => 'boolean'];
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function checkItem(): BelongsTo
    {
        return $this->belongsTo(CheckItem::class);
    }
}
