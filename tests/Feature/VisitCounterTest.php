<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Models\Visit;
use App\Services\VisitCounter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitCounterTest extends TestCase
{
    use RefreshDatabase;

    public function test_visits_are_counted_once_per_session_on_public_pages(): void
    {
        $this->get('/')->assertOk();
        $this->get('/presentation')->assertOk();

        $this->assertSame(1, Visit::query()->where('date', today()->toDateString())->value('count'));

        // Nouvelle session : nouvelle visite.
        $this->flushSession();
        $this->get('/')->assertOk();

        $this->assertSame(2, Visit::query()->where('date', today()->toDateString())->value('count'));

        $counter = app(VisitCounter::class);
        $this->assertSame(2, $counter->today());
        $this->assertSame(2, $counter->tracked());
        $this->assertSame(2, $counter->current());
    }

    public function test_bots_errors_redirects_and_admin_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html))')
            ->get('/')
            ->assertOk();

        $this->get('/index.php?page=presentation')->assertRedirect('/presentation');
        $this->get('/page-qui-nexiste-pas')->assertNotFound();
        $this->get('/bcpadmin/login')->assertOk();

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_visits_are_grouped_by_day_and_total_includes_legacy_baseline(): void
    {
        Setting::set('visits_baseline', '131326');

        Visit::query()->create(['date' => today()->subDay()->toDateString(), 'count' => 3]);
        Visit::query()->create(['date' => today()->toDateString(), 'count' => 5]);

        $counter = app(VisitCounter::class);

        $this->assertSame(131334, $counter->current());
        $this->assertSame(8, $counter->tracked());
        $this->assertSame(131326, $counter->baseline());
        $this->assertSame(5, $counter->today());

        $days = $counter->lastDays(7);
        $this->assertCount(7, $days);
        $this->assertSame(today()->toDateString(), $days[6]['date']);
        $this->assertSame(5, $days[6]['count']);
        $this->assertSame(3, $days[5]['count']);
        $this->assertSame(0, $days[0]['count']);
    }

    public function test_admin_dashboard_explains_how_visits_are_calculated(): void
    {
        Setting::set('visits_baseline', '131326');

        $admin = User::factory()->admin()->create();
        $admin->forceFill(['app_authentication_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        $this->actingAs($admin)
            ->get('/bcpadmin')
            ->assertOk()
            ->assertSee('Visites du site')
            ->assertSee('Comment c’est calculé')
            ->assertSee('131 326')
            ->assertSee('ancien site');
    }
}
