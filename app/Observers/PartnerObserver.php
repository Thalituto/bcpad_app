<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;

class PartnerObserver
{
    public function created(Partner $partner): void
    {
        $this->log('partner.created', 'Partenaire ajouté : '.$partner->name, $partner);
    }

    public function updated(Partner $partner): void
    {
        $this->log('partner.updated', 'Partenaire modifié : '.$partner->name, $partner);
    }

    public function deleted(Partner $partner): void
    {
        $this->log('partner.deleted', 'Partenaire supprimé : '.$partner->name, $partner);
    }

    private function log(string $action, string $description, Partner $partner): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $partner);
        }
    }
}
