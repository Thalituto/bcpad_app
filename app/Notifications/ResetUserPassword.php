<?php

namespace App\Notifications;

use App\Mail\ResetUserPassword as ResetUserPasswordMail;
use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Bus\Queueable;

class ResetUserPassword extends BaseResetPassword
{
    use Queueable;

    public string $url;

    /**
     * URL de réinitialisation fournie par Filament (page admin dédiée).
     */
    protected function resetUrl($notifiable): string
    {
        return $this->url;
    }

    /**
     * E-mail de réinitialisation aux couleurs du BCPAD, envoyé immédiatement (sans file d'attente).
     */
    public function toMail($notifiable)
    {
        return (new ResetUserPasswordMail($notifiable, $this->url))
            ->to($notifiable->getEmailForPasswordReset());
    }
}
