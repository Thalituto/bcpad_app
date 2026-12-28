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
            'partenaires' => ['/partenaires', 'Les principaux partenaires du BCPAD-ONGD sont :'],
            'videos' => ['/videos', 'Vidéos BCPAD'],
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

    public function test_personnel_page_lists_staff_without_separation_three_rows_per_page_and_next_button(): void
    {
        // Page 1 : 12 membres (3 lignes de 4), bouton « Suivant », pas de tableau « Liste du personnel clé ».
        $this->get('/personnel')
            ->assertOk()
            ->assertSee('Ir. Sylvain TUTONDELE MAHEMA')
            ->assertSee('Directeur de l’école populaire de Kasi-PRODAK')
            ->assertDontSee('Judith MANEKA NZUZI')
            ->assertSee('Suivant')
            ->assertDontSee('Liste du personnel clé')
            ->assertDontSee('Expérience professionnelle');

        // Page 2 : les 4 membres restants.
        $this->get('/personnel?page=2')
            ->assertOk()
            ->assertSee('Judith MANEKA NZUZI')
            ->assertSee('Franck LUKALAKIESE DISWASANI')
            ->assertSee('Précédent')
            ->assertDontSee('Ir. Sylvain TUTONDELE MAHEMA');

        // L'ancienne page séparée redirige vers la liste unique.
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
}
