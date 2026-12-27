<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\StaffProfile;
use Illuminate\Support\Facades\Auth;

class StaffProfileObserver
{
    public function created(StaffProfile $profile): void
    {
        $this->log('staff-profile.created', 'Personnel clé ajouté : '.$profile->designation, $profile);
    }

    public function updated(StaffProfile $profile): void
    {
        $this->log('staff-profile.updated', 'Personnel clé modifié : '.$profile->designation, $profile);
    }

    public function deleted(StaffProfile $profile): void
    {
        $this->log('staff-profile.deleted', 'Personnel clé supprimé : '.$profile->designation, $profile);
    }

    private function log(string $action, string $description, StaffProfile $profile): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $profile);
        }
    }
}
