<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Inspection extends Model
{
        // 判定の選択肢（アプリ全体でここを基準）
    public const SEVERITIES = ['正常', '要観察', '要対応'];


    protected $fillable = [
        'equipment_id',
        'user_id',
        'inspected_on',
        'is_ok',
        'note',
        'ai_severity',
        'ai_summary',
        'final_severity',
        'severity_changed_by',
        'severity_changed_at',
    ];

    protected function casts(): array
    {
        return [
            'inspected_on' => 'date',
            'is_ok' => 'boolean',
            'severity_changed_at' => 'datetime',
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

    public function followUps(): HasMany
    {
        return $this->hasMany(InspectionFollowUp::class);
    }



    // 画面に表示する判定：担当者の判定がなければAI判定
    protected function severity(): Attribute
    {
        return Attribute::get(fn () => $this->final_severity ?? $this->ai_severity);
    }

    public function severityChanger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'severity_changed_by');
    }
}
