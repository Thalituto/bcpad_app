<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    public function created(User $user): void
    {
        $this->log('user.created', "Utilisateur créé : {$user->name}", $user);
    }

    public function updated(User $user): void
    {
        $this->log('user.updated', "Utilisateur modifié : {$user->name}", $user);
    }

    public function deleted(User $user): void
    {
        $this->log('user.deleted', "Utilisateur supprimé : {$user->name}", $user);
    }

    private function log(string $action, string $description, User $user): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $user);
        }
    }
}
