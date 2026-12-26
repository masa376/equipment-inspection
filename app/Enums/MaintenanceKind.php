<?php

namespace App\Enums;

enum MaintenanceKind: string
{
    case Periodic = 'periodic';
    case Failure = 'failure';
    case Repair = 'repair';

    public function label(): string
    {
        return match ($this) {
            self::Periodic => '定期保守',
            self::Failure => '故障',
            self::Repair => '修理',
        };
    }
}
