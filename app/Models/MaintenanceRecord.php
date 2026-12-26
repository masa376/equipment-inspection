<?php

namespace App\Models;

use App\Enums\MaintenanceKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'equipment_id',
        'user_id',
        'performed_on',
        'kind',
        'vendor',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'performed_on' => 'date',
            'kind' => MaintenanceKind::class,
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
}
