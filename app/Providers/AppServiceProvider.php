<?php

namespace App\Providers;

use App\Models\Partner;
use App\Models\Setting;
use App\Notifications\ResetUserPassword;
use Filament\Auth\Notifications\ResetPassword as FilamentResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Notification de réinitialisation de mot de passe : e-mail BCPAD envoyé immédiatement
        // (la notification Filament d'origine passe par la file d'attente).
        $this->app->bind(FilamentResetPassword::class, ResetUserPassword::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['partials.topbar', 'partials.footer'], function ($view): void {
            $view->with('siteInfo', Setting::siteInfo());
        });

        View::composer('pages.contact', function ($view): void {
            $view->with('contactInfo', Setting::contactPageInfo());
        });

        View::composer(['partials.footer', 'pages.partenaires'], function ($view): void {
            $view->with('partners', Partner::visible());
        });

        // Limitation des requêtes sur les pages publiques (par IP).
        RateLimiter::for('public-site', fn (Request $request): Limit => Limit::perMinute(180)->by($request->ip()));

        // Formulaire de contact : 5 envois par minute et par IP.
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinute(5)->by($request->ip()));
    }
}
