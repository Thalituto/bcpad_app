<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Resources\StaffProfiles\Pages\CreateStaffProfile;
use App\Filament\Resources\StaffProfiles\Pages\EditStaffProfile;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Filament\Widgets\StatsOverview;
use App\Models\Activity;
use App\Models\Member;
use App\Models\Message;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\StaffProfile;
use App\Models\User;
use App\Models\Video;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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

    private function admin(): User
    {
        $admin = User::factory()->admin()->create();

        // Le 2FA est obligatoire pour tous les comptes du backoffice : on simule un compte déjà configuré.
        $admin->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        return $admin;
    }

    private function modo(): User
    {
        $modo = User::factory()->create(['role' => User::ROLE_MODO]);
        $modo->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        return $modo;
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/posts')->assertRedirect('/admin/login');
    }

    public function test_admin_can_access_every_admin_page(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            '/admin',
            '/admin/posts',
            '/admin/posts/create',
            '/admin/slides',
            '/admin/slides/create',
            '/admin/members',
            '/admin/members/create',
            '/admin/staff-profiles',
            '/admin/staff-profiles/create',
            '/admin/messages',
            '/admin/users',
            '/admin/users/create',
            '/admin/videos',
            '/admin/videos/create',
            '/admin/activities',
            '/admin/reglages',
            '/admin/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_without_two_factor_is_invited_to_set_it_up(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertRedirect();
        $this->assertStringNotContainsString('/admin/login', (string) $response->headers->get('Location'));
    }

    public function test_moderator_can_access_content_but_not_administration(): void
    {
        $this->actingAs($this->modo());

        $this->get('/admin')->assertOk();
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/posts/create')->assertOk();
        $this->get('/admin/messages')->assertOk();

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/slides')->assertForbidden();
        $this->get('/admin/members')->assertForbidden();
        $this->get('/admin/staff-profiles')->assertForbidden();
        $this->get('/admin/videos')->assertForbidden();
        $this->get('/admin/activities')->assertForbidden();
        $this->get('/admin/reglages')->assertForbidden();
    }

    public function test_admin_can_create_a_post_with_a_cover_image(): void
    {
        Storage::fake('uploads');
        $admin = $this->admin();
        $this->actingAs($admin);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Nouvel article de test',
                'content' => '<p>Un contenu <strong>riche</strong> pour le test.</p>',
                'published' => true,
                'published_at' => now()->subMinute()->format('Y-m-d H:i:s'),
                'user_id' => $admin->id,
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

        $this->get('/actualites/'.$post->id)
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
        $this->get('/actualites/'.$scheduled->id)->assertNotFound();
    }

    public function test_only_admins_can_delete_posts_and_users_cannot_delete_themselves(): void
    {
        $admin = $this->admin();
        $modo = $this->modo();
        $post = Post::factory()->create();

        $this->actingAs($admin);
        $this->assertTrue(PostResource::canDelete($post));
        $this->assertFalse(UserResource::canDelete($admin));
        $this->assertTrue(UserResource::canDelete($modo));

        $this->actingAs($modo);
        $this->assertFalse(PostResource::canDelete($post));
        $this->assertFalse(UserResource::canViewAny());
    }

    public function test_admin_can_create_a_user_with_a_hashed_password(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Nouveau Modérateur',
                'email' => 'moderateur@bcpad.test',
                'role' => User::ROLE_MODO,
                'password' => 'motdepasse-solide',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', 'moderateur@bcpad.test')->sole();

        $this->assertSame('Nouveau Modérateur', $user->name);
        $this->assertSame(User::ROLE_MODO, $user->role);
        $this->assertNotSame('motdepasse-solide', $user->password);
        $this->assertTrue(Hash::check('motdepasse-solide', $user->password));
        $this->assertDatabaseHas('activities', ['action' => 'user.created']);
    }

    public function test_user_creation_requires_a_password_of_at_least_eight_characters(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Court',
                'email' => 'court@bcpad.test',
                'role' => User::ROLE_MODO,
                'password' => '1234',
            ])
            ->call('create')
            ->assertHasFormErrors(['password']);

        $this->assertDatabaseMissing('users', ['email' => 'court@bcpad.test']);
    }

    public function test_admin_can_update_the_contact_recipient_email(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(ManageSettings::class)
            ->fillForm(['contact_email' => 'contact@bcpad.test'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('settings', ['key' => 'contact_email', 'value' => 'contact@bcpad.test']);
        $this->assertSame('contact@bcpad.test', Setting::contactEmail());
    }

    public function test_settings_page_requires_a_valid_email(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(ManageSettings::class)
            ->fillForm(['contact_email' => 'pas-un-email'])
            ->call('save')
            ->assertHasFormErrors(['contact_email']);
    }

    public function test_admin_can_update_header_contact_information_and_site_displays_it(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'phone' => '+243 99 00 00 000',
                'header_email' => 'info@bcpad.test',
                'opening_hours' => 'Lundi - Vendredi : 9h00 - 17h00',
                'contact_email' => 'contact@bcpad.test',
            ])
            ->call('save')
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

    public function test_dashboard_widget_displays_visit_counter(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(StatsOverview::class)
            ->assertOk()
            ->assertSee('Visites')
            ->assertSee('Articles publiés');
    }

    public function test_admin_can_create_a_home_slide(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->admin());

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
        $this->actingAs($this->admin());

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
            ->call('save')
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
        $this->actingAs($this->admin());

        Livewire::test(CreateMember::class)
            ->fillForm([
                'photo' => UploadedFile::fake()->image('membre.jpg', 600, 800),
                'name' => 'Nouveau Membre',
                'role' => 'Chargé de mission',
                'group' => Member::GROUP_KEY,
                'position' => 9,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $member = Member::query()->sole();

        $this->assertSame('Nouveau Membre', $member->name);
        $this->assertSame('Chargé de mission', $member->role);
        $this->assertSame(Member::GROUP_KEY, $member->group);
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
        $this->actingAs($this->admin());
        $member = Member::factory()->create(['name' => 'Ancien Nom', 'role' => 'Ancienne fonction']);

        Livewire::test(EditMember::class, ['record' => $member->getKey()])
            ->fillForm([
                'name' => 'Nom Mis À Jour',
                'role' => 'Nouvelle fonction',
                'group' => Member::GROUP_KEY,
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

    public function test_personnel_pages_list_members_by_group_and_hide_inactive_ones(): void
    {
        Member::factory()->create(['name' => 'Membre Clé Actif', 'group' => Member::GROUP_KEY, 'position' => 1]);
        Member::factory()->inactive()->create(['name' => 'Membre Clé Masqué', 'group' => Member::GROUP_KEY]);
        Member::factory()->pools()->create(['name' => 'Animateur De Pool', 'group' => Member::GROUP_POOLS]);

        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Membre Clé Actif')
            ->assertDontSee('Membre Clé Masqué')
            ->assertDontSee('Animateur De Pool');

        $this->get('/personnel-b')
            ->assertOk()
            ->assertSee('Animateur De Pool')
            ->assertDontSee('Membre Clé Actif');
    }

    public function test_admin_can_create_update_and_delete_a_key_staff_profile(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateStaffProfile::class)
            ->fillForm([
                'designation' => 'Ir Vigny MUZANDI LUVINGILA',
                'experience' => '20 ans',
                'diploma' => 'Architecte',
                'position' => 4,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $profile = StaffProfile::query()->sole();
        $this->assertDatabaseHas('activities', ['action' => 'staff-profile.created']);

        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Liste du personnel clé')
            ->assertSee('Ir Vigny MUZANDI LUVINGILA')
            ->assertSee('20 ans')
            ->assertSee('Architecte');

        Livewire::test(EditStaffProfile::class, ['record' => $profile->getKey()])
            ->fillForm([
                'designation' => 'Ir Vigny MUZANDI LUVINGILA',
                'experience' => '21 ans',
                'diploma' => 'Architecte (INBTP)',
                'position' => 4,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('staff_profiles', ['id' => $profile->getKey(), 'experience' => '21 ans']);
        $this->get('/personnel')->assertSee('21 ans')->assertSee('Architecte (INBTP)');

        Livewire::test(EditStaffProfile::class, ['record' => $profile->getKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('staff_profiles', ['id' => $profile->getKey()]);
        $this->assertDatabaseHas('activities', ['action' => 'staff-profile.deleted']);
    }

    public function test_opening_a_message_marks_it_as_read_and_logs_it(): void
    {
        $this->actingAs($this->admin());
        $message = Message::factory()->create();

        $this->assertTrue($message->isUnread());

        Livewire::test(ViewMessage::class, ['record' => $message->getKey()])
            ->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertDatabaseHas('activities', ['action' => 'message.read']);
    }

    public function test_admin_can_add_a_video(): void
    {
        $this->actingAs($this->admin());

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

        $this->actingAs($this->admin());
        Post::factory()->create(['title' => 'Article rédigé dans l\'admin', 'user_id' => auth()->id()]);

        $this->assertSame('post.created', Activity::query()->sole()->action);
    }
}
