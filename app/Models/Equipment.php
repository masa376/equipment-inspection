<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\Modality;

class Equipment extends Model
{
    protected $fillable = [
        'name',
        'modality',
        'location',
        'manufacturer',
        'model_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'modality'  => Modality::class,
            'is_active' => 'boolean',
        ];
    }

    public function checkItems(): HasMany
    {
        return $this->hasMany(CheckItem::class)->orderBy('sort_order');
    }


    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }


    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeWithTodayInspection(Builder $query): void
    {
        $query->with([
            'inspections' => fn ($q) => $q->whereDate('inspected_on', today())
                ->with(['user', 'results.checkItem']),
        ]);
    }
}
