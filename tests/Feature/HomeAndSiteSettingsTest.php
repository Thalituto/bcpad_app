<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\Partner;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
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

    public function test_experience_counter_increments_each_year_since_2020(): void
    {
        Carbon::setTestNow('2020-06-01');

        $this->get('/')->assertOk()->assertSee('data-to="28"', false);
        $this->get('/presentation')->assertOk()->assertSee('data-to="28"', false);
        $this->get('/contact')->assertOk()->assertSee('data-to="28"', false);

        Carbon::setTestNow('2026-06-01');

        $this->get('/')->assertOk()->assertSee('data-to="34"', false);
        $this->get('/presentation')->assertOk()->assertSee('data-to="34"', false);
        $this->get('/contact')->assertOk()->assertSee('data-to="34"', false);

        Carbon::setTestNow();
    }

    public function test_partners_page_and_footer_display_active_partners_from_database(): void
    {
        $visible = Partner::factory()->create(['name' => 'Partenaire Visible', 'position' => 1]);
        Partner::factory()->inactive()->create(['name' => 'Partenaire Caché', 'position' => 2]);

        $this->get('/partenaires')
            ->assertOk()
            ->assertSee('Les principaux partenaires du BCPAD-ONGD sont :')
            ->assertSee('Partenaire Visible')
            ->assertSee($visible->logoUrl())
            ->assertDontSee('Partenaire Caché');

        $this->get('/')
            ->assertOk()
            ->assertSee('Partenaire Visible')
            ->assertDontSee('Partenaire Caché')
            ->assertSee('m-footer__partners', false);
    }

    public function test_videos_page_and_home_display_videos_added_in_admin(): void
    {
        Video::factory()->create([
            'title' => 'Vidéo ajoutée dans l’admin',
            'url' => 'https://www.youtube.com/watch?v=abcdefghijk',
        ]);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Vidéos BCPAD')
            ->assertSee('Vidéo ajoutée dans l’admin')
            ->assertSee('https://www.youtube.com/embed/abcdefghijk')
            ->assertSee('https://i.ytimg.com/vi/abcdefghijk/hqdefault.jpg')
            ->assertDontSee('BCPAD, activités_2017-2019');

        $this->get('/')
            ->assertOk()
            ->assertSee('Vidéo ajoutée dans l’admin')
            ->assertSee('https://i.ytimg.com/vi/abcdefghijk/hqdefault.jpg')
            ->assertDontSee('BCPAD, activités_2017-2019');
    }

    public function test_videos_page_and_home_fall_back_to_legacy_videos_when_table_is_empty(): void
    {
        $this->get('/videos')
            ->assertOk()
            ->assertSee('Résumé des activités 2023-2025 – BCPAD / 23e CEC')
            ->assertSee('BCPAD, activités_2017-2019');

        $this->get('/')
            ->assertOk()
            ->assertSee('Résumé des activités 2023-2025 – BCPAD / 23e CEC')
            ->assertSee('BCPAD, activités_2017-2019');
    }

    public function test_footer_no_longer_contains_the_dead_support_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Liens Important')
            ->assertDontSee('>Support</a>', false);
    }

    public function test_gallery_page_and_home_gallery_use_legacy_photos_then_admin_photos(): void
    {
        // Table vide : les photos historiques s'affichent.
        $this->get('/galerie')
            ->assertOk()
            ->assertSee('Quelques réalisations du BCPAD en images')
            ->assertSee('Pont de Luozi, cité de Luozi (Mini-plan)')
            ->assertSee('data-gallery', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Quelques réalisations du BCPAD en images')
            ->assertSee('C.S. Monga');

        // Photos gérées dans l'admin : la galerie et l'accueil reflètent la base.
        GalleryImage::factory()->featured()->create([
            'title' => 'Réalisation gérée en admin',
            'description' => 'Description affichée sur l’accueil.',
            'category' => 'sante',
            'image' => 'assetsgallery/images/galleryhome/gmonga.jpg',
            'position' => 1,
        ]);

        $this->get('/galerie')
            ->assertOk()
            ->assertSee('Réalisation gérée en admin')
            ->assertSee('Centres de santé')
            ->assertDontSee('Pont de Luozi, cité de Luozi (Mini-plan)');

        $this->get('/')
            ->assertOk()
            ->assertSee('Réalisation gérée en admin')
            ->assertSee('Description affichée sur l’accueil.')
            ->assertDontSee('C.S. Monga');
    }

    public function test_inner_pages_no_longer_reference_the_old_hero_photo(): void
    {
        $this->get('/valeurs')
            ->assertOk()
            ->assertDontSee('Industries_hero.jpg')
            ->assertDontSee('contact_hero.jpg');
    }
}
