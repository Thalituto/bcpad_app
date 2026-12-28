<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_displays_the_form_and_contact_information(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('id="contact-form"', false)
            ->assertSee('name="message"', false)
            ->assertSee('Envoyer')
            ->assertSee('REPUBLIQUE DEMOCRATIQUE DU CONGO .')
            ->assertSee('(+243) 81 51 26 433 : 097419124')
            ->assertSee('bcpad_cec@yahoo.fr/ tutomah@yahoo.fr')
            ->assertSee('Envoyez nous un message');
    }

    public function test_a_contact_message_is_stored_and_sent_to_the_configured_recipient(): void
    {
        Mail::fake();
        config()->set('bcpad.contact_email', 'destinataire@bcpad.test');

        $response = $this->post('/contact', [
            'name' => 'Jean Visiteur',
            'email' => 'jean@example.com',
            'subject' => 'Demande d\'information',
            'message' => "Bonjour,\nJe souhaite des informations sur vos projets.",
        ]);

        $response->assertRedirect(route('pages.contact').'#formulaire-contact');
        $response->assertSessionHas('contact_status');

        $message = Message::query()->sole();
        $this->assertSame('Jean Visiteur', $message->name);
        $this->assertSame('jean@example.com', $message->email);
        $this->assertSame("Bonjour,\nJe souhaite des informations sur vos projets.", $message->body);
        $this->assertNull($message->read_at);

        Mail::assertSent(NewContactMessage::class, function (NewContactMessage $mail): bool {
            return $mail->hasTo('destinataire@bcpad.test')
                && $mail->hasReplyTo('jean@example.com');
        });

        $this->assertDatabaseHas('activities', ['action' => 'message.received']);
    }

    public function test_the_admin_setting_overrides_the_env_recipient(): void
    {
        Mail::fake();
        config()->set('bcpad.contact_email', 'env@bcpad.test');
        Setting::set('contact_email', 'admin@bcpad.test');

        $this->post('/contact', [
            'name' => 'Marie',
            'email' => 'marie@example.com',
            'subject' => 'Partenariat',
            'message' => 'Bonjour, nous souhaitons collaborer avec vous.',
        ])->assertSessionHas('contact_status');

        Mail::assertSent(NewContactMessage::class, fn (NewContactMessage $mail): bool => $mail->hasTo('admin@bcpad.test'));
    }

    public function test_mail_failure_is_hidden_from_the_visitor_and_the_message_is_still_saved(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP indisponible'));

        $response = $this->post('/contact', [
            'name' => 'Jean Visiteur',
            'email' => 'jean@example.com',
            'subject' => 'Question',
            'message' => 'Bonjour, le message doit bien être enregistré.',
        ]);

        $response->assertRedirect(route('pages.contact').'#formulaire-contact');
        $response->assertSessionHas(
            'contact_status',
            'Merci ! Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.',
        );

        $this->assertDatabaseCount('messages', 1);
        $this->assertDatabaseHas('activities', ['action' => 'message.received']);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        Mail::fake();

        $this->from('/contact')->post('/contact', [])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_form_is_rate_limited_after_five_submissions_per_minute(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Visiteur répété',
            'email' => 'visiteur@example.com',
            'subject' => 'Question',
            'message' => 'Bonjour, voici une question pour le BCPAD.',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->post('/contact', $payload)->assertRedirect();
        }

        $this->post('/contact', $payload)->assertStatus(429);
        $this->assertDatabaseCount('messages', 5);
    }

    public function test_contact_form_rejects_invalid_email_and_honeypot(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'pas-un-email',
            'subject' => 'Spam',
            'message' => 'Achat de liens',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors(['email', 'website']);

        $this->assertDatabaseCount('messages', 0);
        Mail::assertNothingSent();
    }
}
