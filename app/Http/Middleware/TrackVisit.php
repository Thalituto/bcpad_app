<?php

namespace App\Http\Middleware;

use App\Services\VisitCounter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    /**
     * Enregistre une visite pour les pages publiques HTML consultées (une par session).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldCount($request, $response)) {
            app(VisitCounter::class)->hit($request);
        }

        return $response;
    }

    /**
     * Détermine si la requête doit être comptée comme une visite.
     */
    private function shouldCount(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }

        $purpose = strtolower((string) ($request->header('Sec-Purpose') ?? $request->header('Purpose') ?? ''));

        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'prerender')) {
            return false;
        }

        $userAgent = (string) $request->userAgent();

        if ($userAgent === '') {
            return false;
        }

        return preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|whatsapp|telegram|curl|wget|python|monitoring|uptime|headless|lighthouse|pingdom|ahrefs|semrush/i', $userAgent) !== 1;
    }
}
