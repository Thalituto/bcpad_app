<?php

namespace Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PDOException;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    private function connectionRefusedException(): QueryException
    {
        return new QueryException(
            'mysql',
            'select * from `sessions` where `id` = ? limit 1',
            ['abc'],
            new PDOException('SQLSTATE[HY000] [2002] Connection refused', 2002),
        );
    }

    public function test_database_connection_failure_renders_a_friendly_503_page_without_technical_details(): void
    {
        $response = $this->app->make(ExceptionHandler::class)
            ->render(Request::create('/personnel'), $this->connectionRefusedException());

        $this->assertSame(503, $response->getStatusCode());

        $html = (string) $response->getContent();
        $this->assertStringContainsString('Service momentanément indisponible', $html);
        $this->assertStringContainsString('BCPAD', $html);
        $this->assertStringNotContainsString('Réessayer', $html);
        $this->assertStringNotContainsString('Retour à l’accueil', $html);
        $this->assertStringNotContainsString('SQLSTATE', $html);
        $this->assertStringNotContainsString('QueryException', $html);
        $this->assertStringNotContainsString('vendor/laravel', $html);
        $this->assertStringNotContainsString('sessions', $html);
    }

    public function test_database_connection_failure_returns_json_503_for_json_requests(): void
    {
        $request = Request::create('/api/test', 'GET', [], [], [], ['HTTP_ACCEPT' => 'application/json']);

        $response = $this->app->make(ExceptionHandler::class)
            ->render($request, $this->connectionRefusedException());

        $this->assertSame(503, $response->getStatusCode());
        $this->assertSame(['message' => 'Service momentanément indisponible.'], $response->getData(true));
    }

    public function test_500_error_view_is_standalone_and_branded(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('Une erreur est survenue', $html);
        $this->assertStringContainsString('Erreur 500', $html);
        $this->assertStringContainsString('/assets/img/logo/CEC.jpg', $html);
        $this->assertStringNotContainsString('SQLSTATE', $html);
    }

    public function test_production_example_env_disables_debug(): void
    {
        $example = (string) file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('APP_ENV=production', $example);
        $this->assertStringContainsString('APP_DEBUG=false', $example);
    }
}
