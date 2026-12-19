<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Inspection extends Model
{
    protected $fillable = [
        'equipment_id',
        'user_id',
        'inspected_on',
        'is_ok',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'inspected_on' => 'date',
            'is_ok' => 'boolean',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(InspectionResult::class);
    }


    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('inspected_on', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('inspected_on', '<=', $to))
            ->when($filters['equipment_id'] ?? null, fn ($q, $id) => $q->where('equipment_id', $id))
            ->when($filters['result'] ?? null, fn ($q, $result) => $q->where('is_ok', $result === 'ok'));
    }
}
