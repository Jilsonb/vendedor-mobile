<?php

namespace App\Traits;

use Carbon\Carbon;

trait CanEditWithinTime
{
    public function canEdit($user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($this->created_by !== $user->id) {
            return false;
        }

        return Carbon::parse($this->created_at)
            ->addMinutes(60)
            ->isFuture();
    }
}