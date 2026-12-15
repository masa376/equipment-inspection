<?php

namespace App\Models;

use App\Enums\InputType;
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
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'input_type' => InputType::class,
            'min_value' => 'float',
            'max_value' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
