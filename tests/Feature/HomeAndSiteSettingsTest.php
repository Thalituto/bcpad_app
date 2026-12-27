<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAndSiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_active_slides_ordered_by_position(): void
    {
        Slide::factory()->create(['title' => 'Slide deuxième', 'position' => 2]);
        Slide::factory()->create(['title' => 'Slide premier', 'position' => 1]);
        Slide::factory()->inactive()->create(['title' => 'Slide masqué', 'position' => 3]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Slide premier', 'Slide deuxième'])
            ->assertDontSee('Slide masqué');
    }

    public function test_home_falls_back_to_default_slides_when_none_are_configured(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pont de Luozi')
            ->assertSee('BCPAD-CEC')
            ->assertSee('Écoles');
    }

    public function test_home_displays_the_modern_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('La mission du BCPAD')
            ->assertSee('Toutes les actualités')
            ->assertSee('Retrouvez toutes les vidéos sur notre chaîne YouTube')
            ->assertSee('Quelques réalisations du BCPAD en images')
            ->assertDontSee('Industries_hero.jpg')
            ->assertDontSee('jssor_1');
    }

    public function test_header_displays_default_contact_information(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('+243 81 51 26 433')
            ->assertSee('bcpad_cec@yahoo.fr')
            ->assertSee('Lundi - Vendredi: 8:00 - 16:00 / fermer le week-end');
    }

    public function test_header_displays_contact_information_saved_in_settings(): void
    {
        Setting::set('phone', '+243 99 00 00 000');
        Setting::set('header_email', 'info@bcpad.test');
        Setting::set('opening_hours', 'Lundi - Vendredi : 9h00 - 17h00');

        $this->get('/')
            ->assertOk()
            ->assertSee('+243 99 00 00 000')
            ->assertSee('info@bcpad.test')
            ->assertSee('Lundi - Vendredi : 9h00 - 17h00')
            ->assertDontSee('+243 81 51 26 433');
    }

    public function test_public_footer_does_not_display_the_visit_counter_anymore(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('visites.');
    }

    public function test_inner_pages_no_longer_reference_the_old_hero_photo(): void
    {
        $this->get('/valeurs')
            ->assertOk()
            ->assertDontSee('Industries_hero.jpg')
            ->assertDontSee('contact_hero.jpg');
    }
}
