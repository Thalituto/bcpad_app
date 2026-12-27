<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;

class MemberObserver
{
    public function created(Member $member): void
    {
        $this->log('member.created', 'Membre ajouté : '.$this->label($member), $member);
    }

    public function updated(Member $member): void
    {
        $this->log('member.updated', 'Membre modifié : '.$this->label($member), $member);
    }

    public function deleted(Member $member): void
    {
        $this->log('member.deleted', 'Membre supprimé : '.$this->label($member), $member);
    }

    private function label(Member $member): string
    {
        return $member->name ?: $member->role;
    }

    private function log(string $action, string $description, Member $member): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $member);
        }
    }
}
