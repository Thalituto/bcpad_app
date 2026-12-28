<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\GalleryImages\Pages\CreateGalleryImage;
use App\Filament\Resources\GalleryImages\Pages\EditGalleryImage;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Filament\Resources\Partners\Pages\CreatePartner;
use App\Filament\Resources\Partners\Pages\EditPartner;
use App\Filament\Resources\Partners\PartnerResource;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Resources\Slides\SlideResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Filament\Resources\Videos\VideoResource;
use App\Mail\NewUserCredentials;
use App\Mail\ResetUserPassword as ResetUserPasswordMail;
use App\Models\Activity;
use App\Models\GalleryImage;
use App\Models\Member;
use App\Models\Message;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\User;
use App\Models\Video;
use App\Notifications\ResetUserPassword;
use Filament\Actions\DeleteAction;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function superAdmin(): User
    {
        $admin = User::factory()->superAdmin()->create();

        // Le 2FA est obligatoire pour les administrateurs : on simule un compte déjà configuré.
        $admin->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        return $admin;
    }

    private function plainAdmin(): User
    {
        $admin = User::factory()->admin()->create();

        $admin->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        return $admin;
    }

    private function moderator(): User
    {
        $moderator = User::factory()->create(['role' => User::ROLE_MODO]);
        $moderator->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        return $moderator;
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/bcpadmin')->assertRedirect('/bcpadmin/login');
        $this->get('/bcpadmin/posts')->assertRedirect('/bcpadmin/login');
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_admin_can_access_every_admin_page(): void
    {
        $this->actingAs($this->superAdmin());

        foreach ([
            '/bcpadmin',
            '/bcpadmin/posts',
            '/bcpadmin/posts/create',
            '/bcpadmin/slides',
            '/bcpadmin/slides/create',
            '/bcpadmin/members',
            '/bcpadmin/members/create',
            '/bcpadmin/partners',
            '/bcpadmin/partners/create',
            '/bcpadmin/messages',
            '/bcpadmin/users',
            '/bcpadmin/users/create',
            '/bcpadmin/videos',
            '/bcpadmin/videos/create',
            '/bcpadmin/gallery-images',
            '/bcpadmin/gallery-images/create',
            '/bcpadmin/activities',
            '/bcpadmin/reglages',
            '/bcpadmin/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_failed_login_shows_a_neutral_message(): void
    {
        User::factory()->create([
            'email' => 'compte@bcpad.test',
            'password' => 'bon-mot-de-passe',
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'compte@bcpad.test',
                'password' => 'mauvais-mot-de-passe',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.']);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'inconnu@bcpad.test',
                'password' => 'mauvais-mot-de-passe',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.']);
    }

    public function test_forgotten_password_page_is_accessible_from_login(): void
    {
        $this->get('/bcpadmin/login')
            ->assertOk()
            ->assertSee('Mot de passe oublié');

        $this->get('/bcpadmin/password-reset/request')
            ->assertOk();
    }

    public function test_password_reset_link_is_sent_immediately_with_a_branded_email(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'name' => 'Compte Oublié',
            'email' => 'oublie@bcpad.test',
        ]);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => 'oublie@bcpad.test'])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($user, ResetUserPassword::class, function (ResetUserPassword $notification) use ($user): bool {
            $this->assertStringContainsString('/bcpadmin/password-reset/reset?', $notification->url);

            $mailable = $notification->toMail($user);
            $this->assertInstanceOf(ResetUserPasswordMail::class, $mailable);
            $this->assertSame($user->email, $mailable->to[0]['address'] ?? null);
            $this->assertStringContainsString('/bcpadmin/password-reset/reset?', $mailable->render());

            return true;
        });
    }

    public function test_user_can_reset_their_password_from_the_admin_link(): void
    {
        $user = User::factory()->admin()->create(['password' => 'ancien-mot-de-passe']);
        $token = Password::broker()->createToken($user);

        Livewire::test(ResetPassword::class, ['email' => $user->email, 'token' => $token])
            ->fillForm([
                'password' => 'nouveau-mot-de-passe',
                'passwordConfirmation' => 'nouveau-mot-de-passe',
            ])
            ->call('resetPassword')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('nouveau-mot-de-passe', $user->fresh()->password));
        $this->assertFalse(Hash::check('ancien-mot-de-passe', $user->fresh()->password));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'nouveau-mot-de-passe',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();
    }

    public function test_only_super_admin_without_two_factor_is_forced_to_set_it_up(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->get('/bcpadmin');

        $response->assertRedirect();
        $this->assertStringNotContainsString('/bcpadmin/login', (string) $response->headers->get('Location'));
    }

    public function test_admin_without_two_factor_can_access_admin_and_only_gets_a_suggestion(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/bcpadmin')
            ->assertOk()
            ->assertSee('activez la double authentification (2FA)')
            ->assertSee('Configurer dans mon profil');

        $this->get('/bcpadmin/posts')->assertOk();
        $this->get('/bcpadmin/reglages')->assertOk();
        $this->get('/bcpadmin/users')->assertOk();
    }

    public function test_moderator_without_two_factor_can_access_admin_and_only_gets_a_suggestion(): void
    {
        $moderator = User::factory()->create(['role' => User::ROLE_MODO]);

        $this->actingAs($moderator)
            ->get('/bcpadmin')
            ->assertOk()
            ->assertSee('activez la double authentification (2FA)')
            ->assertSee('Configurer dans mon profil');

        $this->get('/bcpadmin/posts')->assertOk();
        $this->get('/bcpadmin/messages')->assertOk();
        $this->get('/bcpadmin/profile')->assertOk();
    }

    public function test_moderator_with_two_factor_does_not_see_the_suggestion(): void
    {
        $this->actingAs($this->moderator())
            ->get('/bcpadmin')
            ->assertOk()
            ->assertDontSee('Configurer dans mon profil');
    }

    public function test_administrator_can_manage_moderators_but_never_sees_the_super_admin(): void
    {
        Mail::fake();
        $superAdmin = $this->superAdmin();
        $otherAdmin = $this->plainAdmin();
        $moderator = $this->moderator();
        $admin = $this->plainAdmin();
        $this->actingAs($admin);

        foreach ([
            '/bcpadmin',
            '/bcpadmin/posts',
            '/bcpadmin/slides',
            '/bcpadmin/members',
            '/bcpadmin/partners',
            '/bcpadmin/videos',
            '/bcpadmin/gallery-images',
            '/bcpadmin/gallery-images/create',
            '/bcpadmin/messages',
            '/bcpadmin/reglages',
            '/bcpadmin/users',
            '/bcpadmin/users/create',
            '/bcpadmin/users/'.$moderator->getKey().'/edit',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Le super administrateur est invisible pour un administrateur.
        $this->get('/bcpadmin/users')
            ->assertOk()
            ->assertSee($moderator->name)
            ->assertDontSee($superAdmin->name)
            ->assertDontSee($superAdmin->email);

        $this->get('/bcpadmin/users/'.$superAdmin->getKey().'/edit')->assertNotFound();
        $this->get('/bcpadmin/activities')->assertForbidden();

        // Un administrateur ne peut ni modifier ni supprimer un autre admin ni le super admin.
        $this->get('/bcpadmin/users/'.$otherAdmin->getKey().'/edit')->assertForbidden();
        $this->assertFalse(UserResource::canEdit($superAdmin));
        $this->assertFalse(UserResource::canEdit($otherAdmin));
        $this->assertFalse(UserResource::canDelete($superAdmin));
        $this->assertFalse(UserResource::canDelete($otherAdmin));
        $this->assertTrue(UserResource::canEdit($moderator));
        $this->assertTrue(UserResource::canDelete($moderator));
        $this->assertFalse(UserResource::canDeleteAny());

        // Il peut créer un modérateur, mais pas un administrateur ni un super administrateur.
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Modérateur Ajouté Par Admin',
                'email' => 'modo-ajoute@bcpad.test',
                'role' => User::ROLE_ADMIN,
            ])
            ->call('create')
            ->assertHasFormErrors(['role']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Modérateur Ajouté Par Admin',
                'email' => 'modo-ajoute@bcpad.test',
                'role' => User::ROLE_MODO,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'modo-ajoute@bcpad.test',
            'role' => User::ROLE_MODO,
        ]);

        Livewire::test(Dashboard::class)
            ->assertOk()
            ->assertSee('Visites du site')
            ->assertDontSee('Activité récente')
            ->assertSee('Utilisateurs')
            ->assertDontSee('Comptes utilisateurs')
            ->assertDontSee('Sécurité du backoffice');
    }

    public function test_super_admin_can_manage_admins_and_moderators_but_never_create_a_second_super_admin(): void
    {
        Mail::fake();
        $superAdmin = $this->superAdmin();
        $this->actingAs($superAdmin);

        $this->assertSame([
            User::ROLE_SUPERADMIN => 'Super administrateur',
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_MODO => 'Modérateur',
        ], User::roleOptions());

        $this->assertTrue(UserResource::canViewAny());
        $this->assertTrue(UserResource::canCreate());
        $this->assertFalse(UserResource::canDelete($superAdmin));
        $this->get('/bcpadmin/users')->assertOk();
        $this->get('/bcpadmin/users/create')->assertOk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Administrateur Ajouté',
                'email' => 'admin-ajoute@bcpad.test',
                'role' => User::ROLE_SUPERADMIN,
            ])
            ->call('create')
            ->assertHasFormErrors(['role']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Administrateur Ajouté',
                'email' => 'admin-ajoute@bcpad.test',
                'role' => User::ROLE_ADMIN,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'admin-ajoute@bcpad.test',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertDatabaseCount('users', 2);
        $this->assertSame(1, User::query()->where('role', User::ROLE_SUPERADMIN)->count());
    }

    public function test_there_is_never_more_than_one_super_admin_and_it_cannot_be_demoted_or_deleted(): void
    {
        $superAdmin = $this->superAdmin();

        try {
            User::factory()->superAdmin()->create();
            $this->fail('Un second super administrateur ne devrait pas pouvoir être créé.');
        } catch (ValidationException) {
            // Attendu.
        }

        try {
            $superAdmin->update(['role' => User::ROLE_ADMIN]);
            $this->fail('Le super administrateur ne devrait pas pouvoir être rétrogradé.');
        } catch (ValidationException) {
            // Attendu.
        }

        try {
            $superAdmin->delete();
            $this->fail('Le super administrateur ne devrait pas pouvoir être supprimé.');
        } catch (ValidationException) {
            // Attendu.
        }

        $this->assertSame(User::ROLE_SUPERADMIN, $superAdmin->fresh()->role);
    }

    public function test_moderator_can_delete_posts_and_messages_from_the_admin(): void
    {
        $moderator = $this->moderator();
        $post = Post::factory()->create();
        $message = Message::factory()->create();

        $this->actingAs($moderator);

        Livewire::test(EditPost::class, ['record' => $post->slug])
            ->callAction(DeleteAction::class);
        $this->assertDatabaseMissing('posts', ['id' => $post->getKey()]);

        Livewire::test(ViewMessage::class, ['record' => $message->getKey()])
            ->callAction(DeleteAction::class);
        $this->assertDatabaseMissing('messages', ['id' => $message->getKey()]);
    }

    public function test_moderator_can_manage_all_content_but_not_users_or_administration(): void
    {
        $this->actingAs($this->moderator());

        foreach ([
            '/bcpadmin',
            '/bcpadmin/posts',
            '/bcpadmin/posts/create',
            '/bcpadmin/messages',
            '/bcpadmin/slides',
            '/bcpadmin/slides/create',
            '/bcpadmin/members',
            '/bcpadmin/members/create',
            '/bcpadmin/partners',
            '/bcpadmin/partners/create',
            '/bcpadmin/videos',
            '/bcpadmin/videos/create',
            '/bcpadmin/gallery-images',
            '/bcpadmin/gallery-images/create',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/bcpadmin/users')->assertForbidden();
        $this->get('/bcpadmin/users/create')->assertForbidden();
        $this->get('/bcpadmin/activities')->assertForbidden();
        $this->get('/bcpadmin/reglages')->assertForbidden();
    }

    public function test_moderator_can_create_and_delete_site_content(): void
    {
        Storage::fake('uploads');
        $moderator = $this->moderator();
        $this->actingAs($moderator);

        $this->assertTrue(SlideResource::canCreate());
        $this->assertTrue(MemberResource::canCreate());
        $this->assertTrue(PartnerResource::canCreate());
        $this->assertTrue(VideoResource::canCreate());

        Livewire::test(CreateVideo::class)
            ->fillForm([
                'title' => 'Vidéo ajoutée par le modérateur',
                'url' => 'https://www.youtube.com/watch?v=moderateur1',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('videos', ['title' => 'Vidéo ajoutée par le modérateur']);

        Livewire::test(CreatePartner::class)
            ->fillForm([
                'name' => 'Partenaire du modérateur',
                'logo' => UploadedFile::fake()->image('logo.png', 400, 200),
                'position' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $partner = Partner::query()->where('name', 'Partenaire du modérateur')->sole();
        $this->assertTrue(PartnerResource::canDelete($partner));

        Livewire::test(EditPartner::class, ['record' => $partner->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('partners', ['id' => $partner->getKey()]);

        $message = Message::factory()->create();
        $post = Post::factory()->create();

        $this->assertTrue(MessageResource::canDelete($message));
        $this->assertTrue(PostResource::canDelete($post));
        $this->assertFalse(UserResource::canViewAny());
        $this->assertFalse(UserResource::canCreate());
    }

    public function test_moderator_can_add_edit_and_remove_a_featured_gallery_image(): void
    {
        Storage::fake('uploads');
        $moderator = $this->moderator();
        $this->actingAs($moderator);

        Livewire::test(CreateGalleryImage::class)
            ->fillForm([
                'image' => UploadedFile::fake()->image('realisation.jpg', 1200, 800),
                'title' => 'Nouvelle réalisation en images',
                'category' => 'ecoles',
                'description' => 'Une école construite par le BCPAD.',
                'is_featured' => true,
                'position' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $image = GalleryImage::query()->where('title', 'Nouvelle réalisation en images')->sole();
        $this->assertSame('ecoles', $image->category);
        $this->assertTrue($image->is_featured);
        $this->assertStringStartsWith('assetsgallery/images/galerie/', $image->image);
        Storage::disk('uploads')->assertExists($image->image);
        $this->assertDatabaseHas('activities', ['action' => 'gallery.created']);

        $this->get('/galerie')
            ->assertOk()
            ->assertSee('Nouvelle réalisation en images')
            ->assertSee('Écoles')
            ->assertDontSee('Pont de Luozi, cité de Luozi (Mini-plan)');

        $this->get('/')
            ->assertOk()
            ->assertSee('Nouvelle réalisation en images')
            ->assertSee('Une école construite par le BCPAD.');

        // Masquée : disparaît de la galerie et de l'accueil.
        Livewire::test(EditGalleryImage::class, ['record' => $image->getKey()])
            ->fillForm(['is_active' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/galerie')->assertOk()->assertDontSee('Nouvelle réalisation en images');
        $this->get('/')->assertOk()->assertDontSee('Nouvelle réalisation en images');

        Livewire::test(EditGalleryImage::class, ['record' => $image->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('gallery_images', ['id' => $image->getKey()]);
        $this->assertDatabaseHas('activities', ['action' => 'gallery.deleted']);
    }

    public function test_admin_can_create_a_post_with_a_cover_image(): void
    {
        Storage::fake('uploads');
        $admin = $this->superAdmin();
        $this->actingAs($admin);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Nouvel article de test',
                'content' => '<p>Un contenu <strong>riche</strong> pour le test.</p>',
                'published' => true,
                'published_at' => now()->subMinute()->format('Y-m-d H:i:s'),
                'image' => UploadedFile::fake()->image('couverture.jpg', 1200, 800),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->where('title', 'Nouvel article de test')->sole();

        $this->assertTrue($post->published);
        $this->assertSame($admin->id, $post->user_id);
        $this->assertStringEndsWith('.jpg', $post->image);
        $this->assertStringNotContainsString('/', $post->image);
        Storage::disk('uploads')->assertExists('img/posts/'.$post->image);
        $this->assertDatabaseHas('activities', ['action' => 'post.created']);

        $this->get('/actualites')
            ->assertOk()
            ->assertSee('Nouvel article de test');

        $this->get('/actualites/'.$post->slug)
            ->assertOk()
            ->assertSee('Un contenu <strong>riche</strong> pour le test.', false);
    }

    public function test_future_dated_posts_are_not_public_before_their_publication_date(): void
    {
        $scheduled = Post::factory()->create([
            'title' => 'Article programmé',
            'published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get('/actualites')->assertOk()->assertDontSee('Article programmé');
        $this->get('/actualites/'.$scheduled->slug)->assertNotFound();
    }

    public function test_content_can_be_deleted_by_moderators_and_users_stay_admin_only(): void
    {
        $admin = $this->superAdmin();
        $moderator = $this->moderator();
        $post = Post::factory()->create();

        $this->actingAs($admin);
        $this->assertTrue(PostResource::canDelete($post));
        $this->assertFalse(UserResource::canDelete($admin));
        $this->assertTrue(UserResource::canDelete($moderator));

        $this->actingAs($moderator);
        $this->assertTrue(PostResource::canDelete($post));
        $this->assertFalse(UserResource::canViewAny());
        $this->assertFalse(UserResource::canDelete($admin));
    }

    public function test_admin_can_create_a_user_with_a_generated_password_sent_by_email_and_shown_once(): void
    {
        Mail::fake();
        $this->actingAs($this->superAdmin());

        $component = Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Nouveau Modérateur',
                'email' => 'moderateur@bcpad.test',
                'role' => User::ROLE_MODO,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified('Compte créé');

        $user = User::query()->where('email', 'moderateur@bcpad.test')->sole();

        $this->assertSame('Nouveau Modérateur', $user->name);
        $this->assertSame(User::ROLE_MODO, $user->role);
        $this->assertDatabaseHas('activities', ['action' => 'user.created']);

        Mail::assertSent(NewUserCredentials::class, function (NewUserCredentials $mail) use ($user): bool {
            return $mail->hasTo('moderateur@bcpad.test')
                && $mail->user->is($user)
                && strlen($mail->plainPassword) >= 12
                && Hash::check($mail->plainPassword, $user->fresh()->password)
                && str_contains($mail->render(), '/bcpadmin/login');
        });

        // La page d'édition ne réaffiche pas le mot de passe.
        $this->get('/bcpadmin/users/'.$user->id.'/edit')
            ->assertOk()
            ->assertDontSee('Mot de passe généré');
    }

    public function test_password_cannot_be_changed_when_editing_a_user(): void
    {
        $this->actingAs($this->superAdmin());
        $user = User::factory()->create([
            'name' => 'Compte À Modifier',
            'role' => User::ROLE_MODO,
            'password' => 'mot-de-passe-initial',
        ]);

        // Aucun champ mot de passe dans le formulaire d'édition d'un utilisateur.
        $this->get('/bcpadmin/users/'.$user->id.'/edit')
            ->assertOk()
            ->assertDontSee('Nouveau mot de passe')
            ->assertDontSee('Mot de passe');

        Livewire::test(EditUser::class, ['record' => $user->getKey()])
            ->fillForm(['name' => 'Compte Renommé'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Compte Renommé', $user->fresh()->name);
        $this->assertTrue(Hash::check('mot-de-passe-initial', $user->fresh()->password));
    }

    public function test_article_author_is_the_connected_user_and_is_displayed_on_the_site(): void
    {
        Storage::fake('uploads');
        $admin = $this->superAdmin();
        $moderator = $this->moderator();
        $this->actingAs($admin);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Article signé par son auteur',
                'content' => '<p>Contenu de l’article.</p>',
                'published' => true,
                'published_at' => now()->subMinute()->format('Y-m-d H:i:s'),
                'image' => UploadedFile::fake()->image('article.jpg', 1200, 800),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->where('title', 'Article signé par son auteur')->sole();
        $this->assertSame($admin->id, $post->user_id);

        $this->get('/actualites/'.$post->slug)
            ->assertOk()
            ->assertSee('Publié par')
            ->assertSee($admin->name);

        // Un autre utilisateur qui modifie l'article ne change pas l'auteur.
        $this->actingAs($moderator);
        Livewire::test(EditPost::class, ['record' => $post->slug])
            ->fillForm(['title' => 'Article signé par son auteur (modifié)'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame($admin->id, $post->fresh()->user_id);
        $this->assertSame($admin->name, $post->fresh()->writer->name);
    }

    public function test_admin_can_update_the_contact_recipient_email(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(ManageSettings::class)
            ->fillForm(['contact_email' => 'contact@bcpad.test'])
            ->call('saveContactRecipient')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('settings', ['key' => 'contact_email', 'value' => 'contact@bcpad.test']);
        $this->assertSame('contact@bcpad.test', Setting::contactEmail());
    }

    public function test_settings_page_requires_a_valid_email(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(ManageSettings::class)
            ->fillForm(['contact_email' => 'pas-un-email'])
            ->call('saveContactRecipient')
            ->assertHasFormErrors(['contact_email']);
    }

    public function test_settings_page_has_one_save_button_per_block_and_each_saves_independently(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(ManageSettings::class)
            ->assertOk()
            ->assertSee('Enregistrer l’en-tête')
            ->assertSee('Enregistrer les informations')
            ->assertSee('Enregistrer l’adresse')
            ->fillForm([
                'phone' => '+243 99 11 22 33',
                'contact_email' => 'nouveau-destinataire@bcpad.test',
            ])
            ->call('saveHeader')
            ->assertHasNoFormErrors();

        // Seul le bloc « En-tête » a été enregistré.
        $this->assertSame('+243 99 11 22 33', Setting::get('phone'));
        $this->assertNotSame('nouveau-destinataire@bcpad.test', Setting::contactEmail());

        Livewire::test(ManageSettings::class)
            ->fillForm(['contact_email' => 'nouveau-destinataire@bcpad.test'])
            ->call('saveContactRecipient')
            ->assertHasNoFormErrors();

        $this->assertSame('nouveau-destinataire@bcpad.test', Setting::contactEmail());
        $this->assertSame('+243 99 11 22 33', Setting::get('phone'));
    }

    public function test_admin_can_update_header_contact_information_and_site_displays_it(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'phone' => '+243 99 00 00 000',
                'header_email' => 'info@bcpad.test',
                'opening_hours' => 'Lundi - Vendredi : 9h00 - 17h00',
                'contact_email' => 'contact@bcpad.test',
            ])
            ->call('saveHeader')
            ->assertHasNoFormErrors();

        $this->assertSame('+243 99 00 00 000', Setting::get('phone'));
        $this->assertSame('info@bcpad.test', Setting::get('header_email'));
        $this->assertSame('Lundi - Vendredi : 9h00 - 17h00', Setting::get('opening_hours'));

        $this->get('/')
            ->assertOk()
            ->assertSee('+243 99 00 00 000')
            ->assertSee('info@bcpad.test')
            ->assertSee('Lundi - Vendredi : 9h00 - 17h00');
    }

    public function test_dashboard_displays_stats_visits_and_activity(): void
    {
        $admin = $this->superAdmin();
        $this->actingAs($admin);

        Livewire::test(Dashboard::class)
            ->assertOk()
            ->assertSee('Bonjour, '.$admin->name)
            ->assertSee('Articles publiés')
            ->assertSee('Visites')
            ->assertSee('Comment c’est calculé')
            ->assertSee('Activité récente');
    }

    public function test_admin_layout_exposes_dark_mode_switch_and_profile_page_keeps_sidebar_without_sidebar_profile_item(): void
    {
        $admin = $this->superAdmin();
        $this->actingAs($admin);

        $this->get('/bcpadmin')
            ->assertOk()
            ->assertSee('fi-theme-switcher', false);

        $this->get('/bcpadmin/profile')
            ->assertOk()
            ->assertSee('fi-sidebar', false);

        $this->get('/bcpadmin/posts/create')
            ->assertOk()
            ->assertSee('Créer')
            ->assertDontSee('Ajouter un autre');
    }

    public function test_super_admin_dashboard_shows_accounts_then_stats_then_security(): void
    {
        $superAdmin = $this->superAdmin();
        $adminWithout2fa = User::factory()->admin()->create(['name' => 'Admin Sans 2FA', 'email' => 'admin-sans-2fa@bcpad.test']);
        $moderator = $this->moderator();

        $this->actingAs($superAdmin)
            ->get('/bcpadmin')
            ->assertOk()
            ->assertSeeInOrder(['Comptes utilisateurs', 'Articles publiés', 'Sécurité du backoffice'])
            ->assertSee('Admin Sans 2FA')
            ->assertSee('admin-sans-2fa@bcpad.test')
            ->assertSee('2FA à activer')
            ->assertSee('2FA active')
            ->assertSee('Comptes sans 2FA')
            ->assertSee('Voir le compte')
            ->assertSee($moderator->name);
    }

    public function test_moderator_dashboard_shows_visits_but_not_administration_widgets(): void
    {
        $moderator = $this->moderator();
        $this->actingAs($moderator);

        Livewire::test(Dashboard::class)
            ->assertOk()
            ->assertSee('Bonjour, '.$moderator->name)
            ->assertSee('Articles publiés')
            ->assertSee('Visites du site')
            ->assertSee('Comment c’est calculé')
            ->assertDontSee('Activité récente')
            ->assertDontSee('Utilisateurs');
    }

    public function test_admin_can_create_a_home_slide(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->superAdmin());

        Livewire::test(CreateSlide::class)
            ->fillForm([
                'title' => 'Nouveau slide',
                'subtitle' => 'Un sous-titre de présentation.',
                'image' => UploadedFile::fake()->image('slide.jpg', 1600, 900),
                'position' => 0,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $slide = Slide::query()->sole();

        $this->assertSame('Nouveau slide', $slide->title);
        $this->assertTrue($slide->is_active);
        $this->assertStringStartsWith('assets/img/slide/', $slide->image);
        Storage::disk('uploads')->assertExists($slide->image);

        $this->get('/')
            ->assertOk()
            ->assertSee('Nouveau slide')
            ->assertSee('Un sous-titre de présentation.');
    }

    public function test_admin_can_update_contact_page_information_and_contact_page_displays_it(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'phone' => '+243 81 51 26 433',
                'header_email' => 'bcpad_cec@yahoo.fr',
                'opening_hours' => 'Lundi - Vendredi: 8:00 - 16:00',
                'contact_email' => 'contact@bcpad.test',
                'contact_address_title' => 'Siège du BCPAD',
                'contact_address' => 'Kimpese, Kongo Central',
                'contact_phone' => '+243 00 00 00 000',
                'contact_phone_label' => 'Appelez-nous',
                'contact_emails' => 'info@bcpad.test / contact@bcpad.test',
                'contact_email_label' => 'Écrivez-nous',
            ])
            ->call('saveContactInfo')
            ->assertHasNoFormErrors();

        $this->assertSame('+243 00 00 00 000', Setting::get('contact_phone'));

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Siège du BCPAD')
            ->assertSee('Kimpese, Kongo Central')
            ->assertSee('+243 00 00 00 000')
            ->assertSee('Appelez-nous')
            ->assertSee('info@bcpad.test / contact@bcpad.test')
            ->assertSee('Écrivez-nous')
            ->assertDontSee('(+243) 81 51 26 433 : 097419124');
    }

    public function test_admin_can_create_a_team_member_with_a_photo(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->superAdmin());

        Livewire::test(CreateMember::class)
            ->fillForm([
                'photo' => UploadedFile::fake()->image('membre.jpg', 600, 800),
                'name' => 'Nouveau Membre',
                'role' => 'Chargé de mission',
                'position' => 9,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $member = Member::query()->sole();

        $this->assertSame('Nouveau Membre', $member->name);
        $this->assertSame('Chargé de mission', $member->role);
        $this->assertStringStartsWith('assets/img/team/', $member->photo);
        Storage::disk('uploads')->assertExists($member->photo);
        $this->assertDatabaseHas('activities', ['action' => 'member.created']);

        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Nouveau Membre')
            ->assertSee('Chargé de mission');
    }

    public function test_admin_can_update_and_delete_a_team_member(): void
    {
        $this->actingAs($this->superAdmin());
        $member = Member::factory()->create(['name' => 'Ancien Nom', 'role' => 'Ancienne fonction']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->fillForm([
                'name' => 'Nom Mis À Jour',
                'role' => 'Nouvelle fonction',
                'position' => 2,
                'is_active' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('members', ['id' => $member->getKey(), 'name' => 'Nom Mis À Jour', 'role' => 'Nouvelle fonction']);
        $this->assertDatabaseHas('activities', ['action' => 'member.updated']);

        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Nom Mis À Jour')
            ->assertDontSee('Ancien Nom');

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('members', ['id' => $member->getKey()]);
        $this->assertDatabaseHas('activities', ['action' => 'member.deleted']);
    }

    public function test_personnel_page_lists_active_members_and_hides_inactive_ones(): void
    {
        Member::factory()->create(['name' => 'Membre Actif', 'position' => 1]);
        Member::factory()->inactive()->create(['name' => 'Membre Masqué']);

        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Membre Actif')
            ->assertDontSee('Membre Masqué');

        $this->get('/personnel-b')->assertRedirect('/personnel');
    }

    public function test_admin_can_create_update_and_delete_a_partner(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->superAdmin());

        Livewire::test(CreatePartner::class)
            ->fillForm([
                'name' => 'Nouveau Partenaire',
                'logo' => UploadedFile::fake()->image('logo.png', 400, 200),
                'url' => 'https://partenaire.example',
                'position' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $partner = Partner::query()->sole();
        $this->assertSame('Nouveau Partenaire', $partner->name);
        $this->assertStringStartsWith('assets/img/partenaires/', $partner->logo);
        Storage::disk('uploads')->assertExists($partner->logo);
        $this->assertDatabaseHas('activities', ['action' => 'partner.created']);

        $this->get('/partenaires')
            ->assertOk()
            ->assertSee('Nouveau Partenaire')
            ->assertSee('https://partenaire.example');

        Livewire::test(EditPartner::class, ['record' => $partner->getKey()])
            ->fillForm([
                'name' => 'Partenaire Renommé',
                'url' => null,
                'position' => 2,
                'is_active' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('partners', ['id' => $partner->getKey(), 'name' => 'Partenaire Renommé']);
        $this->get('/partenaires')->assertSee('Partenaire Renommé')->assertDontSee('Nouveau Partenaire');

        // Désactivé : masqué sur la page et dans le pied de page.
        Livewire::test(EditPartner::class, ['record' => $partner->getKey()])
            ->fillForm(['is_active' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/partenaires')->assertDontSee('Partenaire Renommé');
        $this->get('/')->assertDontSee('Partenaire Renommé');

        Livewire::test(EditPartner::class, ['record' => $partner->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('partners', ['id' => $partner->getKey()]);
        $this->assertDatabaseHas('activities', ['action' => 'partner.deleted']);
    }

    public function test_opening_a_message_marks_it_as_read_and_logs_it(): void
    {
        $this->actingAs($this->superAdmin());
        $message = Message::factory()->create();

        $this->assertTrue($message->isUnread());

        Livewire::test(ViewMessage::class, ['record' => $message->getKey()])
            ->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertDatabaseHas('activities', ['action' => 'message.read']);
    }

    public function test_admin_can_add_a_video(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(CreateVideo::class)
            ->fillForm([
                'title' => 'Résumé des activités',
                'url' => 'https://www.youtube.com/watch?v=abcdefghijk',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('videos', ['title' => 'Résumé des activités']);
        $this->assertSame(1, Video::query()->count());
        $this->assertDatabaseHas('activities', ['action' => 'video.created']);
    }

    public function test_activity_log_records_editor_changes_only_for_authenticated_users(): void
    {
        Post::factory()->create(['title' => 'Article importé']);

        $this->assertDatabaseCount('activities', 0);

        $this->actingAs($this->superAdmin());
        Post::factory()->create(['title' => 'Article rédigé dans l\'admin', 'user_id' => auth()->id()]);

        $this->assertSame('post.created', Activity::query()->sole()->action);
    }
}
