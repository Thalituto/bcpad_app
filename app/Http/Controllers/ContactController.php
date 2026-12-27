<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\NewContactMessage;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Enregistre un message du formulaire de contact et notifie le destinataire.
     */
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $message = Message::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'body' => $data['message'],
        ]);

        $redirect = redirect()
            ->to(route('pages.contact').'#formulaire-contact')
            ->with('contact_status', 'Merci ! Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.');

        $recipient = Setting::contactEmail();

        if (blank($recipient)) {
            return $redirect;
        }

        try {
            Mail::to($recipient)->send(new NewContactMessage($message));
        } catch (Throwable $exception) {
            report($exception);

            return $redirect->with(
                'contact_status',
                "Votre message a bien été enregistré, mais la notification e-mail n'a pas pu être envoyée.",
            );
        }

        return $redirect;
    }
}
