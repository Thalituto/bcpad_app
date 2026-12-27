# BCPAD — Site vitrine et backoffice

Bureau de Coordination des Projets et d'Appui aux Actions de Développement (BCPAD-CEC).
Site vitrine et backoffice en cours de migration du PHP natif vers Laravel.

## Stack

- **Laravel 13** (PHP >= 8.3 ; local en 8.4, production o2switch à passer en 8.3/8.4)
- **MySQL** (local : MAMP, port 8889)
- **Filament 5** pour le nouveau backoffice (Lot 3, à venir)
- CSS/JS historiques conservés tels quels dans `public/assets`, `public/assetsgallery` et `public/img`

## Arborescence

| Chemin | Rôle |
|---|---|
| `routes/web.php` | Routes publiques et redirections 301 des anciennes URLs `?page=xxx` |
| `app/Http/Controllers/HomeController.php` | Accueil (2 derniers articles publiés) |
| `app/Http/Controllers/PostController.php` | Liste paginée des actualités (`/actualites`) et détail (`/actualites/{id}`) |
| `app/Http/Controllers/LegacyRedirectController.php` | Redirections 301 depuis `index.php?page=...` |
| `app/Models/Post.php`, `app/Models/User.php` | Articles et comptes (rôles `admin` / `modo`) |
| `app/Console/Commands/ImportLegacyContent.php` | Import des comptes et articles depuis la base legacy |
| `app/Services/VisitCounter.php` | Compteur de visites (fichier `storage/app/compteur_visites.txt`) |
| `resources/views/layouts/app.blade.php` | Layout unique (head, topbar, contenu, footer, scripts) |
| `resources/views/partials/` | `topbar`, `footer`, `styles`, `scripts` |
| `resources/views/pages/` | 20 pages éditoriales figées + `home`, `blog`, `post` |
| `resources/views/errors/404.blade.php` | Page 404 |
| `public/assets`, `public/assetsgallery`, `public/img` | Ressources du site (mêmes URLs qu'avant) |
| `legacy/` | Ancien site PHP natif et anciens backoffs (`bcpadmin`, `adminbcall`), conservés pour référence uniquement — **ne pas exécuter en production** |
| `tests/Feature/PublicPagesTest.php` | Tests des pages publiques, du blog et des redirections |

## URLs

| Page | URL |
|---|---|
| Accueil | `/` |
| Actualités | `/actualites` (pagination `?page=2`) |
| Article | `/actualites/{id}` (IDs historiques conservés) |
| Présentation, Historique, Mission, Valeurs | `/presentation`, `/historique`, `/mission`, `/valeurs` |
| Axes stratégiques, Organes délibérants | `/axes-strategiques`, `/organes-deliberants` |
| Personnel, Personnel (b) | `/personnel`, `/personnel-b` |
| Partenaires, Réalisations, Services, Activités | `/partenaires`, `/realisations`, `/services`, `/activites` |
| Opérateur, Maître d'œuvre, Maître d'ouvrage délégué | `/operateur`, `/maitre-oeuvre`, `/maitre-ouvrage-delegue` |
| TEP, Loi organique | `/tep`, `/loi-organique` |
| Galerie, Vidéos, Contact | `/galerie`, `/videos`, `/contact` |

Toutes les anciennes URLs `index.php?page=xxx` (et `index.php?page=post&id=xx`, `index.php?page=blog&p=2`) redirigent en **301** vers la nouvelle URL.

## Démarrage local

```bash
composer install
cp .env.example .env          # puis renseigner la base locale (MAMP : port 8889)
php artisan key:generate

# Base cible (schéma Laravel) + base source (dump legacy importé tel quel)
php artisan migrate
php artisan bcpad:import-legacy --fresh   # comptes + articles depuis la connexion "legacy"

php artisan serve
```

Variables `.env` utiles : `DB_*` (base cible), `LEGACY_DB_*` (base source de l'import), `CONTACT_RECIPIENT_EMAIL` (destinataire du formulaire de contact, à venir).

Tests et formatage :

```bash
php artisan test --compact
vendor/bin/pint --format agent
```

## Notes de migration

- Les comptes `admins` sont importés dans `users` (rôles `admin` / `modo`), mots de passe hachés (bcrypt).
- Les articles sont importés dans `posts` avec leurs IDs d'origine ; les entités HTML héritées (`&eacute;`, `&rsquo;`…) sont décodées à l'import, l'affichage Blade échappe le contenu.
- Les pages de `Pages/` contenaient chacune un document HTML complet : le layout Blade unique charge désormais une seule fois les CSS/JS communs ; les CSS/JS spécifiques restent poussés par page, dans le même ordre de cascade qu'à l'origine.
- Rendu vérifié page par page par captures Playwright avant/après (25 pages, hauteurs identiques).
- Le formulaire de contact, les vidéos et les réglages du site seront gérés dans le backoffice Filament (Lot 3).

## Déploiement o2switch (à venir)

1. Passer le compte en **PHP 8.3 ou 8.4** (cPanel → Sélectionner une version de PHP → Apply).
2. Faire pointer le domaine sur le dossier `public/` (ou placer le contenu de `public/` à la racine web et le reste de l'application hors webroot).
3. Renseigner `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `DB_*`, `LEGACY_DB_*` le temps de l'import, `MAIL_*`, `CONTACT_RECIPIENT_EMAIL`).
4. `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan bcpad:import-legacy`, puis `php artisan optimize`.
5. Ne pas déployer `legacy/` ni les fichiers de développement (`tests/`, `node_modules/`, etc.).

## Plan de migration

- [x] **Lot 0** — Sauvegarde, nettoyage du webroot, `.gitignore`, README
- [x] **Lot 1** — Socle Laravel 13 et site public fidèle (layout Blade unique, 20 pages + accueil, redirections 301, captures avant/après)
- [x] **Lot 2** — Blog et données (modèles, migrations, commande d'import, actualités et détail d'article)
- [ ] **Lot 3** — Backoffice Filament (auth, rôles, articles, médias, vidéos, messages de contact, utilisateurs, réglages)
- [ ] **Lot 4** — Sécurité, nettoyage, recette
- [ ] **Lot 5** — Mise en ligne o2switch

## Git / GitHub

Dépôt privé, branche `main`. Les identifiants de base de données sont exclus via `.gitignore`.

```bash
git add .
git commit -m "..."
git push
```
