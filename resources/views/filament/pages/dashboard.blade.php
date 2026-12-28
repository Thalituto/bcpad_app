<x-filament-panels::page>
    <div class="bcp-dash">
        <section class="bcp-hero">
            <div class="bcp-hero__text">
                <span class="bcp-hero__eyebrow">{{ $todayLabel }}</span>
                <h1 class="bcp-hero__title">Bonjour, {{ $user?->name }}</h1>
                <p class="bcp-hero__subtitle">
                    Bienvenue dans votre espace d’administration BCPAD.
                    <span class="bcp-hero__role">{{ $user?->roleLabel() }}</span>
                </p>
            </div>
            <div class="bcp-hero__actions">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['url'] }}"
                       class="bcp-quick bcp-quick--{{ $action['style'] }}"
                       @if ($action['external']) target="_blank" rel="noopener" @endif>
                        <x-filament::icon :icon="$action['icon']" class="bcp-quick__icon" />
                        <span>{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        @if ($isSuperAdmin && $accounts->isNotEmpty())
            <section class="bcp-panel bcp-accounts" id="bcp-comptes" aria-labelledby="bcp-accounts-title">
                <header class="bcp-panel__head">
                    <div>
                        <h2 id="bcp-accounts-title">Comptes utilisateurs</h2>
                        <p>Les comptes qui ont accès à l’administration du site.</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('index') }}" class="bcp-panel__link">Gérer les utilisateurs</a>
                </header>

                <ul class="bcp-account-list">
                    @foreach ($accounts as $account)
                        <li class="bcp-account">
                            <span class="bcp-account__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                            <div class="bcp-account__body">
                                <span class="bcp-account__name">
                                    {{ $account->name }}
                                    @if ($user?->is($account))
                                        <em>Vous</em>
                                    @endif
                                </span>
                                <span class="bcp-account__mail">{{ $account->email }}</span>
                            </div>
                            <span class="bcp-pill {{ $account->isSuperAdmin() ? 'bcp-pill--orange' : ($account->isAdmin() ? 'bcp-pill--blue' : 'bcp-pill--gray') }}">
                                {{ $account->roleLabel() }}
                            </span>
                            <span class="bcp-pill {{ filled($account->getAppAuthenticationSecret()) ? 'bcp-pill--green' : 'bcp-pill--orange' }}">
                                {{ filled($account->getAppAuthenticationSecret()) ? '2FA active' : '2FA à activer' }}
                            </span>
                            <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('edit', ['record' => $account]) }}" class="bcp-account__edit">Modifier</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($showTwoFactorSuggestion)
            <section class="bcp-2fa" aria-label="Suggestion de sécurité">
                <span class="bcp-2fa__icon">
                    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedShieldCheck" />
                </span>
                <div class="bcp-2fa__text">
                    <strong>Recommandation de sécurité : activez la double authentification (2FA)</strong>
                    <p>Pour mieux protéger votre compte, nous vous recommandons d’activer la double authentification avec une application d’authentification (Google Authenticator, Authy, 1Password…).</p>
                </div>
                <a href="{{ $profileUrl }}" class="bcp-2fa__link">Configurer dans mon profil</a>
            </section>
        @endif

        <section class="bcp-stats" aria-label="Statistiques">
            @foreach ($stats as $stat)
                <a href="{{ $stat['url'] }}" class="bcp-stat bcp-stat--{{ $stat['tone'] }}">
                    <span class="bcp-stat__icon">
                        <x-filament::icon :icon="$stat['icon']" />
                    </span>
                    <span class="bcp-stat__body">
                        <span class="bcp-stat__label">{{ $stat['label'] }}</span>
                        <strong class="bcp-stat__value">{{ is_numeric($stat['value']) ? number_format((int) $stat['value'], 0, ',', ' ') : $stat['value'] }}</strong>
                        <span class="bcp-stat__sub">{{ $stat['sub'] }}</span>
                    </span>
                </a>
            @endforeach
        </section>

        @if ($isSuperAdmin && $security)
            <section class="bcp-panel bcp-security" id="bcp-securite" aria-labelledby="bcp-security-title">
                <header class="bcp-panel__head">
                    <div>
                        <h2 id="bcp-security-title">Sécurité du backoffice</h2>
                        <p>Protection des comptes par la double authentification (2FA).</p>
                    </div>
                </header>

                <div class="bcp-security__inner">
                    <div class="bcp-security__summary">
                        <span class="bcp-security__icon">
                            <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedShieldCheck" />
                        </span>
                        <div>
                            <strong>{{ $security['withTwoFactor'] }} / {{ $security['total'] }} compte{{ $security['total'] > 1 ? 's' : '' }} protégé{{ $security['withTwoFactor'] > 1 ? 's' : '' }} par la 2FA</strong>
                            <p>Votre compte super administrateur est protégé par la double authentification (obligatoire). Pour les administrateurs et les modérateurs, elle est vivement recommandée.</p>
                        </div>
                    </div>

                    @if ($security['withoutTwoFactor']->isNotEmpty())
                        <div class="bcp-security__missing">
                            <span class="bcp-security__label">Comptes sans 2FA</span>
                            <ul class="bcp-security__list">
                                @foreach ($security['withoutTwoFactor'] as $account)
                                    <li>
                                        <span>{{ $account->name }} <small>{{ $account->roleLabel() }}</small></span>
                                        <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('edit', ['record' => $account]) }}" class="bcp-security__action">Voir le compte</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p class="bcp-security__ok">Tous les comptes sont protégés par la double authentification.</p>
                    @endif
                </div>
            </section>
        @endif

        <div class="bcp-grid">
            <section class="bcp-panel bcp-panel--posts">
                <header class="bcp-panel__head">
                    <div>
                        <h2>Derniers articles</h2>
                        <p>Les publications les plus récentes du site.</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Posts\PostResource::getUrl('index') }}" class="bcp-panel__link">Tous les articles</a>
                </header>

                @if ($recentPosts->isEmpty())
                    <p class="bcp-empty">Aucun article pour le moment.</p>
                @else
                    <ul class="bcp-post-list">
                        @foreach ($recentPosts as $post)
                            <li class="bcp-post">
                                <img class="bcp-post__thumb" src="{{ asset('img/posts/'.$post->image) }}" alt="" loading="lazy">
                                <div class="bcp-post__body">
                                    <a href="{{ \App\Filament\Resources\Posts\PostResource::getUrl('edit', ['record' => $post]) }}" class="bcp-post__title">{{ $post->title }}</a>
                                    <span class="bcp-post__meta">
                                        {{ $post->authorName() }}
                                        @if ($post->published_at) · {{ $post->published_at->format('d/m/Y') }} @endif
                                    </span>
                                </div>
                                <span class="bcp-pill {{ $post->published ? 'bcp-pill--green' : 'bcp-pill--gray' }}">
                                    {{ $post->published ? 'Publié' : 'Brouillon' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="bcp-panel bcp-panel--messages">
                <header class="bcp-panel__head">
                    <div>
                        <h2>Derniers messages</h2>
                        <p>Les demandes reçues via le formulaire de contact.</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Messages\MessageResource::getUrl('index') }}" class="bcp-panel__link">Tous les messages</a>
                </header>

                @if ($recentMessages->isEmpty())
                    <p class="bcp-empty">Aucun message reçu pour le moment.</p>
                @else
                    <ul class="bcp-msg-list">
                        @foreach ($recentMessages as $message)
                            <li class="bcp-msg {{ $message->isUnread() ? 'is-unread' : '' }}">
                                <span class="bcp-msg__dot" aria-hidden="true"></span>
                                <div class="bcp-msg__body">
                                    <a href="{{ \App\Filament\Resources\Messages\MessageResource::getUrl('view', ['record' => $message]) }}" class="bcp-msg__subject">
                                        {{ $message->subject ?: 'Sans objet' }}
                                    </a>
                                    <span class="bcp-msg__meta">{{ $message->name }} · {{ $message->created_at?->locale('fr')->diffForHumans() }}</span>
                                </div>
                                @if ($message->isUnread())
                                    <span class="bcp-pill bcp-pill--orange">Nouveau</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        @if ($visits)
            <section class="bcp-panel bcp-visits" id="bcp-visites">
                <header class="bcp-panel__head">
                    <div>
                        <h2>Visites du site</h2>
                        <p>Suivi des consultations du site public.</p>
                    </div>
                </header>

                <div class="bcp-visits__inner">
                    <div class="bcp-visits__summary">
                        <div class="bcp-visits__total">
                            <strong>{{ number_format($visits['total'], 0, ',', ' ') }}</strong>
                            <span>visites au total</span>
                        </div>
                        <div class="bcp-visits__mini">
                            <span><strong>{{ number_format($visits['today'], 0, ',', ' ') }}</strong> aujourd’hui</span>
                            <span><strong>{{ number_format($visits['week'], 0, ',', ' ') }}</strong> sur 7 jours</span>
                            <span><strong>{{ number_format($visits['tracked'], 0, ',', ' ') }}</strong> depuis la migration</span>
                        </div>
                    </div>

                    <div class="bcp-visits__chart" role="img" aria-label="Visites des 7 derniers jours">
                        @foreach ($visits['days'] as $day)
                            @php
                                $height = $day['count'] > 0 ? max(8, (int) round($day['count'] / $visits['max'] * 100)) : 4;
                            @endphp
                            <div class="bcp-visits__bar" title="{{ $day['label'] }} : {{ $day['count'] }} visite{{ $day['count'] > 1 ? 's' : '' }}">
                                <span class="bcp-visits__count">{{ $day['count'] }}</span>
                                <span class="bcp-visits__fill" style="height: {{ $height }}%;"></span>
                                <span class="bcp-visits__label">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="bcp-visits__note">
                    <strong>Comment c’est calculé :</strong> une visite correspond à une session de navigateur, comptée une seule fois
                    quel que soit le nombre de pages consultées. Les robots, les redirections et l’administration ne sont pas comptés.
                    Le total reprend le compteur de l’ancien site ({{ number_format($visits['baseline'], 0, ',', ' ') }} visites)
                    auquel s’ajoutent les visites enregistrées depuis la migration ({{ number_format($visits['tracked'], 0, ',', ' ') }}).
                </p>
            </section>
        @endif

        @if ($isSuperAdmin)
            <section class="bcp-panel bcp-activity">
                <header class="bcp-panel__head">
                    <div>
                        <h2>Activité récente</h2>
                        <p>Les dernières actions effectuées dans l’administration.</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Activities\ActivityResource::getUrl('index') }}" class="bcp-panel__link">Journal d’activité</a>
                </header>

                @if ($recentActivities->isEmpty())
                    <p class="bcp-empty">Aucune activité enregistrée pour le moment.</p>
                @else
                    <ul class="bcp-feed">
                        @foreach ($recentActivities as $activity)
                            <li>
                                <span class="bcp-feed__dot" aria-hidden="true"></span>
                                <div>
                                    <strong>{{ $activity->description }}</strong>
                                    <span>{{ $activity->user?->name ?? 'Système' }} · {{ $activity->created_at?->locale('fr')->diffForHumans() }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif
    </div>
</x-filament-panels::page>
