<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function contentPagesProvider(): array
    {
        return [
            'operateur' => ['/operateur', 'Genre, démocratie et droits humains'],
            'maitre oeuvre' => ['/maitre-oeuvre', 'Forage Nsundi Kapita Longo'],
            'maitre ouvrage delegue' => ['/maitre-ouvrage-delegue', 'matériels informatiques et médicaux'],
            'presentation' => ['/presentation', 'La structure organisationnelle du BCPAD'],
            'historique' => ['/historique', 'Les grandes dates'],
            'mission' => ['/mission', 'La vision du BCPAD'],
            'valeurs' => ['/valeurs', 'Le travail et la prière'],
            'axes strategiques' => ['/axes-strategiques', 'OS 4'],
            'organes deliberants' => ['/organes-deliberants', 'Conseil d’administration'],
            'personnel' => ['/personnel', 'Ir. Sylvain TUTONDELE MAHEMA'],
        ];
    }

    #[DataProvider('contentPagesProvider')]
    public function test_content_pages_use_the_modern_layout(string $uri, string $expectedText): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('m-page-hero', false)
            ->assertSee('class="m-section m-page"', false)
            ->assertSee($expectedText)
            ->assertDontSee('style="font-size:26px"', false)
            ->assertDontSee('class="text-heading"', false);
    }

    public function test_personnel_page_lists_all_staff_without_separation_and_old_page_redirects(): void
    {
        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Ir. Sylvain TUTONDELE MAHEMA')
            ->assertSee('Judith MANEKA NZUZI')
            ->assertSee('Directeur de l’école populaire de Kasi-PRODAK');

        $response = $this->get('/personnel-b');
        $response->assertStatus(301);
        $this->assertStringEndsWith('/personnel', (string) $response->headers->get('Location'));
    }

    public function test_maitre_oeuvre_page_displays_the_modern_project_gallery(): void
    {
        $this->get('/maitre-oeuvre')
            ->assertOk()
            ->assertSee('data-gallery', false)
            ->assertSee('data-lightbox', false)
            ->assertSee('Pont Ndundji, axe Muanda');
    }

    public function test_personnel_page_displays_all_team_members(): void
    {
        $response = $this->get('/personnel')->assertOk();

        foreach (['Rosalie MINA LUNZAYILADIO', 'Norbert LUNSEVILA MAYENIKINI', 'Flodin BITALA NTONTOLO'] as $name) {
            $response->assertSee($name);
        }
    }

    public function test_personnel_page_displays_the_key_staff_experience_and_diploma_table(): void
    {
        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Liste du personnel clé')
            ->assertSee('Expérience professionnelle')
            ->assertSee('Diplôme')
            ->assertSee('Ir Vigny MUZANDI LUVINGILA')
            ->assertSee('27 ans')
            ->assertSee('Architecte')
            ->assertSee('Rose MINA');
    }
}
