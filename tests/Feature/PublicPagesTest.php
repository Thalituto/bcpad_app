<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_the_two_latest_published_posts_only(): void
    {
        $this->freezeTime();

        $draft = Post::factory()->draft()->create(['title' => 'Article en brouillon']);

        Post::factory()->create(['title' => 'Article ancien', 'published_at' => now()->subDays(3)]);
        $recent = Post::factory()->create(['title' => 'Article récent', 'published_at' => now()->subDay()]);
        $latest = Post::factory()->create(['title' => 'Article le plus récent', 'published_at' => now()]);

        $this->get('/')
            ->assertOk()
            ->assertSee($latest->title)
            ->assertSee($recent->title)
            ->assertDontSee('Article ancien')
            ->assertDontSee($draft->title)
            ->assertSee('BCPAD');
    }

    public function test_blog_lists_twelve_published_posts_per_page(): void
    {
        $this->freezeTime();

        Post::factory()->draft()->create(['title' => 'Brouillon invisible']);

        foreach (range(1, 13) as $i) {
            Post::factory()->create([
                'title' => sprintf('Article %02d', $i),
                'published_at' => now()->subMinutes($i),
            ]);
        }

        $this->get('/actualites')
            ->assertOk()
            ->assertSee('Article 01')
            ->assertSee('Article 12')
            ->assertDontSee('Article 13')
            ->assertDontSee('Brouillon invisible');

        $this->get('/actualites?page=2')
            ->assertOk()
            ->assertSee('Article 13')
            ->assertDontSee('Article 01');
    }

    public function test_post_page_displays_a_published_post(): void
    {
        $writer = User::factory()->create(['name' => 'Jean Rédacteur']);

        $post = Post::factory()->for($writer, 'writer')->create([
            'title' => 'Un titre publiable',
            'content' => "Première ligne\nSeconde ligne",
        ]);

        $this->get("/actualites/{$post->slug}")
            ->assertOk()
            ->assertSee('Un titre publiable')
            ->assertSee('Jean Rédacteur')
            ->assertSee('Première ligne')
            ->assertSee('Seconde ligne')
            ->assertSee('Agrandir la photo')
            ->assertSee('data-lightbox-src="/img/posts/'.$post->image.'"', false);
    }

    public function test_post_page_falls_back_to_bcpad_when_author_is_missing(): void
    {
        $post = Post::factory()->create(['user_id' => null, 'title' => 'Sans auteur']);

        $this->get("/actualites/{$post->slug}")
            ->assertOk()
            ->assertSee('Publié par')
            ->assertSee('BCPAD');
    }

    public function test_draft_and_unknown_posts_return_404(): void
    {
        $draft = Post::factory()->draft()->create(['title' => 'Brouillon secret']);

        $this->get("/actualites/{$draft->id}")->assertNotFound();
        $this->get("/actualites/{$draft->slug}")->assertNotFound();
        $this->get('/actualites/999999')->assertNotFound();
        $this->get('/actualites/article-qui-nexiste-pas')->assertNotFound();
        $this->get('/actualites/Titre_Avec_Majuscules')->assertNotFound();
        $this->get('/page-qui-nexiste-pas')->assertNotFound();
    }

    public function test_legacy_numeric_post_url_redirects_permanently_to_slug(): void
    {
        $post = Post::factory()->create(['title' => 'Article avec un slug propre']);

        $response = $this->get("/actualites/{$post->id}");

        $response->assertStatus(301);
        $this->assertSame(
            '/actualites/'.$post->slug,
            parse_url((string) $response->headers->get('Location'), PHP_URL_PATH),
        );
    }

    public function test_post_slugs_are_unique_and_never_only_numeric(): void
    {
        $first = Post::factory()->create(['title' => 'Même titre']);
        $second = Post::factory()->create(['title' => 'Même titre']);
        $numeric = Post::factory()->create(['title' => '2025']);

        $this->assertSame('meme-titre', $first->slug);
        $this->assertSame('meme-titre-2', $second->slug);
        $this->assertSame('article-2025', $numeric->slug);

        $this->get('/actualites/meme-titre')->assertOk();
        $this->get('/actualites/meme-titre-2')->assertOk();
        $this->get('/actualites/article-2025')->assertOk();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function staticPagesProvider(): array
    {
        return [
            'presentation' => ['/presentation'],
            'historique' => ['/historique'],
            'mission' => ['/mission'],
            'valeurs' => ['/valeurs'],
            'axes strategiques' => ['/axes-strategiques'],
            'organes deliberants' => ['/organes-deliberants'],
            'personnel' => ['/personnel'],
            'partenaires' => ['/partenaires'],
            'operateur' => ['/operateur'],
            'maitre oeuvre' => ['/maitre-oeuvre'],
            'maitre ouvrage delegue' => ['/maitre-ouvrage-delegue'],
            'tep' => ['/tep'],
            'loi organique' => ['/loi-organique'],
            'realisations' => ['/realisations'],
            'services' => ['/services'],
            'activites' => ['/activites'],
            'galerie' => ['/galerie'],
            'videos' => ['/videos'],
            'contact' => ['/contact'],
        ];
    }

    #[DataProvider('staticPagesProvider')]
    public function test_static_pages_render(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('BCPAD');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function legacyRedirectsProvider(): array
    {
        return [
            'accueil' => ['/index.php?page=home', '/'],
            'blog' => ['/index.php?page=blog', '/actualites'],
            'blog page 2' => ['/index.php?page=blog&p=2', '/actualites?page=2'],
            'article' => ['/index.php?page=post&id=39', '/actualites/39'],
            'presentation' => ['/index.php?page=presentation', '/presentation'],
            'operateur' => ['/index.php?page=Operateur', '/operateur'],
            'maitre oeuvre' => ['/index.php?page=maitreoeuvre', '/maitre-oeuvre'],
            'maitre ouvrage' => ['/index.php?page=maitreouvrage', '/maitre-ouvrage-delegue'],
            'galerie' => ['/index.php?page=gallerybcpad', '/galerie'],
            'contact' => ['/index.php?page=contact', '/contact'],
            'personnel b (ancienne page)' => ['/index.php?page=personelbcpadb', '/personnel'],
            'sans page' => ['/index.php', '/'],
        ];
    }

    #[DataProvider('legacyRedirectsProvider')]
    public function test_legacy_urls_redirect_permanently(string $legacyUrl, string $expectedPath): void
    {
        $response = $this->get($legacyUrl);

        $response->assertStatus(301);

        $location = (string) $response->headers->get('Location');
        $path = parse_url($location, PHP_URL_PATH) ?: '/';
        $query = parse_url($location, PHP_URL_QUERY);

        $this->assertSame($expectedPath, $path.($query ? '?'.$query : ''));
    }

    public function test_home_query_parameter_redirects_to_clean_url(): void
    {
        $response = $this->get('/?page=contact');

        $response->assertStatus(301);
        $this->assertSame('/contact', parse_url((string) $response->headers->get('Location'), PHP_URL_PATH));
    }

    public function test_unknown_legacy_page_returns_404(): void
    {
        $this->get('/index.php?page=page-inconnue')->assertNotFound();
        $this->get('/index.php?page=post&id=0')->assertNotFound();
    }
}
