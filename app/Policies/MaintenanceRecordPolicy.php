<?php

namespace App\Policies;

use App\Models\MaintenanceRecord;
use App\Models\User;

class MaintenanceRecordPolicy
{
    public function update(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return $user->isAdmin() || $maintenanceRecord->user_id === $user->id;
    }
}
