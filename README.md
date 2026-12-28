# BCPAD — Site vitrine et backoffice

Bureau de Coordination des Projets et d'Appui aux Actions de Développement (BCPAD-CEC).
Site vitrine et backoffice migrés du PHP natif vers Laravel.

## Stack

- **Laravel 13** (PHP >= 8.3 ; local en 8.4, production o2switch à passer en 8.3/8.4)
- **MySQL** (local : MAMP, port 8889)
- **Filament 5** pour le backoffice (`/bcpadmin`), thème aux couleurs du BCPAD
- CSS/JS historiques conservés tels quels dans `public/assets`, `public/assetsgallery` et `public/img`

## Arborescence

| Chemin | Rôle |
|---|---|
| `routes/web.php` | Routes publiques, formulaire de contact et redirections 301 |
| `app/Http/Controllers/HomeController.php` | Accueil (2 derniers articles publiés) |
| `app/Http/Controllers/PostController.php` | Actualités paginées (`/actualites`) et détail (`/actualites/{id}`) |
| `app/Http/Controllers/ContactController.php` | Traitement du formulaire de contact |
| `app/Http/Controllers/TeamController.php` | Page Personnel (`/personnel`) depuis la table `members` (`/personnel-b` redirige en 301) |
| `app/Http/Controllers/VideoController.php` | Page Vidéos BCPAD (`/videos`) depuis la table `videos` |
| `app/Http/Controllers/LegacyRedirectController.php` | Redirections 301 depuis `index.php?page=...` |
| `app/Models/` | `Post`, `User`, `Message`, `Video`, `Slide`, `Member`, `Partner`, `GalleryImage`, `Visit`, `Setting`, `Activity` |
| `app/Observers/` | Journal d'activité (articles, utilisateurs, vidéos, slides, membres, partenaires, messages) |
| `app/Mail/NewContactMessage.php` | Notification e-mail d'un nouveau message de contact |
| `app/Console/Commands/ImportLegacyContent.php` | Import des comptes et articles depuis la base legacy |
| `app/Services/VisitCounter.php` | Compteur de visites par jour (table `visits` + reprise du compteur historique), affiché uniquement dans le tableau de bord admin |
| `app/Http/Middleware/TrackVisit.php` | Enregistre une visite par session sur les pages publiques HTML (hors robots, redirections, erreurs et admin) |
| `app/Filament/Resources/` | Backoffice : Slides d'accueil, Articles, Personnel, Partenaires, Galerie, Messages, Utilisateurs, Vidéos, Journal d'activité |
| `app/Filament/Pages/ManageSettings.php` | Réglages du site (coordonnées de l'en-tête, informations de la page Contact, destinataire du formulaire) |
| `app/Filament/Widgets/StatsOverview.php` | Indicateurs du tableau de bord |
| `resources/views/layouts/app.blade.php` | Layout unique du site public |
| `resources/views/partials/` | `topbar`, `footer`, `styles`, `scripts`, `gallery`, `lightbox` |
| `resources/views/pages/` | 20 pages éditoriales figées + `home`, `blog`, `post`, `contact` |
| `resources/views/emails/contact-message.blade.php` | Gabarit de l'e-mail de notification |
| `resources/views/errors/404.blade.php` | Page 404 |
| `public/assets`, `public/assetsgallery`, `public/img` | Ressources du site (mêmes URLs qu'avant) ; `assets/css/modern.css` et `assets/js/modern.js` portent le design moderne (en-tête, héros, accueil, actualités, article, galeries) |
| `public/img/posts/` | Images des articles (upload du backoffice) |
| `legacy/` | Ancien site PHP natif et anciens backoffs (`bcpadmin`, `adminbcall`), conservés pour référence uniquement — **ne pas exécuter en production** |
| `tests/Feature/` | 89 tests : pages publiques, blog, redirections, contact, galeries, pages de contenu, backoffice |

## URLs publiques

| Page | URL |
|---|---|
| Accueil | `/` |
| Actualités | `/actualites` (pagination `?page=2`) |
| Article | `/actualites/{id}` (IDs historiques conservés) |
| Présentation, Historique, Mission, Valeurs | `/presentation`, `/historique`, `/mission`, `/valeurs` |
| Axes stratégiques, Organes délibérants | `/axes-strategiques`, `/organes-deliberants` |
| Personnel | `/personnel` (`/personnel-b` redirige en 301) |
| Partenaires, Réalisations, Services, Activités | `/partenaires`, `/realisations`, `/services`, `/activites` |
| Opérateur, Maître d'œuvre, Maître d'ouvrage délégué | `/operateur`, `/maitre-oeuvre`, `/maitre-ouvrage-delegue` |
| TEP, Loi organique | `/tep`, `/loi-organique` |
| Galerie, Vidéos, Contact | `/galerie`, `/videos`, `/contact` |

Toutes les anciennes URLs `index.php?page=xxx` (et `index.php?page=post&id=xx`, `index.php?page=blog&p=2`) redirigent en **301** vers la nouvelle URL.

## Backoffice (`/bcpadmin`)

Connexion : `/bcpadmin/login`. **La double authentification (TOTP) est obligatoire uniquement pour le super administrateur** : à la première connexion, il scanne le QR code avec une application d'authentification (Google Authenticator, Authy, 1Password…) et conserve ses codes de récupération. Pour les **administrateurs** et les **modérateurs**, elle est seulement **recommandée** : ils peuvent se connecter sans l'avoir activée et voient sur le tableau de bord un encart « Recommandation de sécurité » avec un lien vers leur profil pour la configurer. La page Profil permet de gérer le 2FA et le mot de passe. En cas d'échec de connexion, un message neutre s'affiche (« Adresse e-mail ou mot de passe incorrect. ») sans indiquer si le compte existe.

**Mot de passe oublié** : le lien « Mot de passe oublié ? » sur la page de connexion ouvre `/bcpadmin/password-reset/request`. Un e-mail aux couleurs du BCPAD (lien valable 60 minutes) est envoyé immédiatement au compte concerné (sans file d'attente, notification `App\Notifications\ResetUserPassword` + gabarit `emails/reset-password.blade.php`), puis l'utilisateur définit un nouveau mot de passe sur `/bcpadmin/password-reset/reset`. Le lien n'est envoyé qu'aux comptes ayant accès au backoffice ; en production, les paramètres SMTP doivent être renseignés dans `.env`.

| Ressource | Super administrateur | Administrateur | Modérateur |
|---|---|---|---|
| Tableau de bord (vue d'ensemble + visites) | ✅ | ✅ | ✅ |
| Slides d'accueil (images, titres, ordre, activation) | ✅ | ✅ | ✅ |
| Personnel (photos, noms, fonctions, ordre, activation) | ✅ | ✅ | ✅ |
| Partenaires (logos, nomination, site web, ordre, activation) | ✅ | ✅ | ✅ |
| Articles : créer, modifier, supprimer | ✅ | ✅ | ✅ |
| Messages de contact : consulter (l'ouverture marque comme lu), supprimer | ✅ | ✅ | ✅ |
| Vidéos (titre, lien YouTube, ordre d'ajout) | ✅ | ✅ | ✅ |
| Galerie (photos, catégories, mise en avant accueil, ordre, activation) | ✅ | ✅ | ✅ |
| Réglages du site (téléphone, e-mail et horaires de l'en-tête ; informations affichées sur la page Contact ; e-mail destinataire) | ✅ | ✅ | ❌ |
| Journal d'activité | ✅ | ❌ | ❌ |
| Utilisateurs : créer et gérer les modérateurs | ✅ | ✅ | ❌ |
| Utilisateurs : administrateurs et super administrateur | ✅ | ❌ | ❌ |

- **Slides d'accueil** : images du carrousel de la page d'accueil (JPG/PNG/WebP, 6 Mo max, redimensionnées à 1920 px), titre, sous-titre, ordre d'affichage et activation. Les 4 slides historiques sont fournis par `SlideSeeder`.
- **Personnel** : ajout, modification et suppression des membres dans une liste unique (photo JPG/PNG/WebP redimensionnée à 800 px, nom facultatif, fonction, ordre d'affichage, activation, réordonnancement). Les 16 membres historiques sont fournis par `TeamMemberSeeder` et s'affichent sur `/personnel` par pages de 12 (3 lignes de 4) avec un bouton « Suivant » ; tant que la table est vide, la page publique affiche la liste historique. L'ancienne URL `/personnel-b` redirige en 301 vers `/personnel`.
- **Partenaires** : logos affichés sur la page `/partenaires` et dans le pied de page (nom, logo JPG/PNG/WebP redimensionné à 600 px, site web facultatif, ordre d'affichage, activation, réordonnancement). Les 11 logos historiques sont fournis par `PartnerSeeder` ; tant que la table est vide, le site affiche la liste historique.
- **Tableau de bord** : bandeau d'accueil avec le compte connecté et son rôle, raccourcis (Nouvel article, Messages ; Slides d'accueil et Vidéos pour le modérateur ; Utilisateurs et Réglages pour l'administrateur et le super administrateur ; Voir le site) ; le super administrateur voit en plus, dans l'ordre, les comptes utilisateurs, les statistiques puis le bloc Sécurité du backoffice, statistiques, derniers articles, derniers messages, suivi des visites accessible à l'administrateur **et au modérateur** (total, aujourd'hui, 7 jours, graphique et explication du calcul) et activité récente (super administrateur uniquement). L'interface du backoffice (barre latérale bleu nuit pleine hauteur, accents orange, page de connexion) est personnalisée dans `public/assets/css/admin.css`, avec prise en charge du **mode sombre** proposé par Filament (menu utilisateur en haut à droite : Clair / Système / Sombre). La page **Profil** reste accessible depuis ce menu et conserve la barre latérale. Les formulaires de création n'affichent que « Créer » et « Annuler » (bouton « Créer & Ajouter un autre » retiré).
- **Articles** : éditeur riche, image de couverture (JPG/PNG/WebP, 5 Mo max, redimensionnée à 1600 px de large), brouillon/publié, publication programmée (une date future masque l'article jusqu'à l'échéance). **L'auteur est automatiquement le compte connecté** (plus de sélection manuelle) et son nom s'affiche sur le site (« Publié par … »). Sur le site, la photo de l'article s'affiche en entier et s'agrandit en plein écran au clic.
- **Galerie** : photos de la galerie `/galerie` et du bloc d'accueil « Quelques réalisations du BCPAD en images » (image JPG/PNG/WebP, 6 Mo max, redimensionnée à 1600 px, légende, catégorie parmi Ponts et routes, Écoles, Centres de santé, Autres bâtiments, Eau et assainissement, Équipements mobiliers, description pour l'accueil, mise en avant sur l'accueil, ordre d'affichage, activation, réordonnancement). Les 33 photos historiques de la galerie et les 4 mises en avant de l'accueil sont fournies par `GallerySeeder` ; tant que la table est vide, le site affiche la galerie historique. Un utilisateur peut ainsi ajouter, modifier, masquer ou supprimer des photos depuis **Admin → Galerie**.
- **Vidéos** : les vidéos ajoutées dans l'admin alimentent la page `/videos` (grille de cartes avec lecture intégrée de la vidéo YouTube au clic) et le bloc vidéo de l'accueil (la plus récente en façade, les 4 dernières en liste). Les 4 vidéos historiques sont fournies par `VideoSeeder` ; tant que la table est vide, le site affiche la liste historique.
- **Utilisateurs** : à la création, un mot de passe sécurisé est généré automatiquement, envoyé par e-mail au nouvel utilisateur (gabarit `emails/user-credentials.blade.php`) et affiché **une seule fois** dans une notification de l'administration (il disparaît au rechargement et n'est jamais réaffiché). En modification, un nouveau mot de passe facultatif (8 caractères minimum) peut être défini. Le super administrateur gère tous les comptes (il peut créer des administrateurs et des modérateurs, jamais un autre super administrateur) ; l'administrateur ne voit et ne gère que les modérateurs (le compte super administrateur est exclu de sa liste et inaccessible).
- **Rôles** : `Super administrateur` (tout, y compris les comptes et le journal d'activité : il est **unique** — il ne peut jamais exister un second super administrateur, et ce compte ne peut être ni supprimé ni rétrogradé), `Administrateur` (tout le contenu, les réglages et la gestion des **modérateurs uniquement** ; il ne voit jamais le compte super administrateur, ne peut ni créer, modifier ni supprimer un administrateur et n'a pas accès au journal d'activité) et `Modérateur` (tout le contenu du site : articles, messages, slides d'accueil, personnel, partenaires et vidéos — mais pas les utilisateurs, les réglages ni le journal d'activité). Les libellés sont définis dans `User::roleOptions()` ; ces règles sont aussi verrouillées côté serveur (`UserResource`, `CreateUser`, `EditUser` et garde-fous du modèle `User`).
- **Messages** : le badge de la barre latérale indique le nombre de messages non lus. Un e-mail de notification est envoyé à l'adresse définie dans **Réglages** (ou, à défaut, dans `CONTACT_RECIPIENT_EMAIL` du `.env`), avec l'adresse du visiteur en `Reply-To`.
- **Réglages du site** : trois blocs indépendants (En-tête du site, Page Contact — informations affichées, Formulaire de contact), chacun avec son propre bouton d’enregistrement qui ne sauvegarde que ce bloc.
- **Journal d'activité** : trace les créations, modifications et suppressions (articles, utilisateurs, vidéos, slides, membres, partenaires, messages) ainsi que les messages reçus/lus.
- Un utilisateur ne peut pas supprimer son propre compte ni modifier son propre rôle. Le compte super administrateur est unique et ne peut être ni supprimé ni rétrogradé.
- **Créer ou déplacer le super administrateur** : commande dédiée (respecte l'unicité du rôle) :
  - créer le compte : `php artisan bcpad:superadmin admin@exemple.org --name="Nom Prénom" --password="MotDePasseSolide"` (sans options, la commande demande l'e-mail, le nom et le mot de passe ; sans `--password` en mode non interactif, un mot de passe est généré et affiché une seule fois) ;
  - promouvoir un compte existant (si aucun super administrateur n'existe) : `php artisan bcpad:superadmin admin@exemple.org` ;
  - transférer le rôle vers un autre compte : `php artisan bcpad:superadmin nouveau@exemple.org --transfer` (l'ancien super administrateur devient administrateur).
  - En cas de perte d'accès : `php artisan make:filament-user` pour recréer un compte, puis `php artisan bcpad:superadmin son@email` (ou `--transfer` si un super administrateur existe déjà).

## Démarrage local

```bash
composer install
cp .env.example .env          # puis renseigner la base locale (MAMP : port 8889)
php artisan key:generate

# Base cible (schéma Laravel) + base source (dump legacy importé tel quel)
php artisan migrate
php artisan bcpad:import-legacy --fresh   # comptes + articles depuis la connexion "legacy"
php artisan db:seed --class=SlideSeeder --force
php artisan db:seed --class=TeamMemberSeeder --force
php artisan db:seed --class=PartnerSeeder --force
php artisan db:seed --class=VideoSeeder --force
php artisan db:seed --class=GallerySeeder --force
php artisan filament:assets               # publie les assets Filament (non versionnés)

php artisan serve
```

Variables `.env` utiles : `DB_*` (base cible), `LEGACY_DB_*` (base source de l'import), `MAIL_*` (envoi des notifications), `CONTACT_RECIPIENT_EMAIL` (destinataire par défaut du formulaire de contact).

Tests et formatage :

```bash
php artisan test --compact
vendor/bin/pint --format agent
```

## Site public — design moderne

- **En-tête** : barre d'informations (téléphone, e-mail, horaires) paramétrable dans l'admin ; menu avec survol uniforme (pilule orange de même taille pour tous les items) et sous-menus arrondis.
- **Héros** : carrousel de la page d'accueil piloté par les slides de l'admin ; pages intérieures avec bandeau dégradé bleu nuit/orange (l'ancienne photo `Industries_hero.jpg` n'est plus utilisée).
- **Accueil** : cartes de services, actualités en cartes compactes (image à gauche), galerie de réalisations, vidéo (vignette cliquable vers YouTube), mission du BCPAD et chiffres clés.
- **Actualités** : article à la une + grille de cartes, pagination moderne ; page article avec photo entière (non recadrée) et visionneuse plein écran au clic, partage, articles associés.
- **Contact** : formulaire, encart d'informations (adresse, téléphone, e-mails) paramétrable dans l'admin, photo de localisation sous le formulaire, chiffres clés.
- **Articles (URL sécurisées)** : chaque article a un **slug unique** généré depuis son titre (jamais uniquement numérique, suffixe `-2`, `-3`… en cas de doublon) ; l'URL publique est `/actualites/{slug}`. Le slug reste stable si le titre est modifié. Seuls les articles publiés et non programmés dans le futur sont accessibles (404 sinon), la route n'accepte que `[a-z0-9-]`, et les anciennes URLs numériques (`/actualites/39` ou `index.php?page=post&id=39`) redirigent en **301** vers l'URL par slug.
- **Galeries** : `/galerie` (alimentée par l'admin via la ressource Galerie), `/tep`, `/loi-organique` et les réalisations de `/maitre-oeuvre` utilisent un composant de galerie moderne (filtres par catégorie, chargement progressif, visionneuse clavier/tactile).
- **Pages de contenu modernisées** (mêmes composants graphiques que le reste du site : bandeau avec fil d'Ariane, cartes, listes, frise chronologique, grilles de photos, appels à l'action) :
  - Services : Opérateur, Maître d'œuvre (avec galerie de réalisations), Maître d'ouvrage délégué ;
  - Qui sommes-nous : Présentation (photo, cartes BCPAD-CEC / BCPAD-ONGD, organigramme, carte, chiffres clés), Historique (récit + frise « Les grandes dates »), Mission et vision, Valeurs (3 cartes, sans photo), Axes stratégiques (4 OS et objectifs), Organes délibérants (+ document PDF), Personnel (trombinoscope paginé — 3 lignes de 4 par page avec bouton « Suivant » — alimenté par l'admin) ;
  - Partenaires : liste des partenaires principaux et grille de logos alimentée par l'admin (repli sur les logos historiques si la table est vide) ;
  - Vidéos BCPAD : grille de vidéos alimentée par l'admin, lecture YouTube intégrée au clic (repli sur les 4 vidéos historiques si la table est vide).
- **Pied de page** : repeint en bleu nuit et orange de la marque, avec coordonnées dynamiques et logos des partenaires issus de l'admin (lien mort « Support » retiré des liens importants).
- **Années d'expérience** : le compteur est calculé automatiquement à partir de l'année de création (`config('bcpad.founded_year')` = 1992) — 28 ans en 2020, 34 ans en 2026 — sur l'accueil, la présentation et la page Contact.
- **Menu mobile / tablette** : sur petit écran, le logo et le bouton burger sont alignés sur la même ligne ; le menu s'ouvre dans un **tiroir coulissant de la droite vers la gauche** avec voile sombre, bouton de fermeture, sous-menus dépliables et fermeture au clic extérieur ou avec Échap.
- **Sécurité** : limitation à 180 requêtes/minute par IP sur les pages publiques, 5 envois/minute sur le formulaire de contact, 5 tentatives/minute sur la connexion admin (Filament).
- **Pages d'erreur** : pages autonomes aux couleurs du BCPAD (`errors/500`, `errors/503`, `errors/404`), sans dépendance à la base de données ni au layout. En cas de base de données injoignable, le visiteur voit une page « Service momentanément indisponible » (HTTP 503) — jamais la trace technique, même si `APP_DEBUG` est activé. En production, garder `APP_ENV=production` et `APP_DEBUG=false` (valeurs par défaut de `.env.example`).
- **Compteur de visites** : plus affiché dans le pied de page public ; il est détaillé dans le tableau de bord de l'admin. Calcul : une visite = une session de navigateur, comptée une seule fois (clé de session `compteur_de_visite`) sur les pages publiques HTML (GET 200), hors robots, préchargements, redirections, erreurs et administration. Les visites sont agrégées par jour dans la table `visits` ; le total ajoute la base historique reprise de l'ancien compteur (`settings.visits_baseline`, issue de `storage/app/compteur_visites.txt` à la migration).

## Notes de migration

- Les comptes `admins` sont importés dans `users` (le premier ancien `admin` devient `superadmin`, les éventuels autres `admin` et les autres comptes deviennent `admin`/`modo`), mots de passe hachés (bcrypt). La migration `promote_admin_role_to_superadmin` convertit les comptes `admin` existants en `superadmin` pour conserver l'accès complet, puis `ensure_single_superadmin` garantit qu'il n'en reste qu'un seul. Si l'adresse de l'auteur d'un ancien article ne correspond à aucun compte, l'article est attribué au premier compte administrateur importé.
- Les articles sont importés dans `posts` avec leurs IDs d'origine ; les entités HTML héritées (`&eacute;`, `&rsquo;`…) sont décodées à l'import, l'affichage Blade échappe le contenu.
- Les pages de `Pages/` contenaient chacune un document HTML complet : le layout Blade unique charge désormais une seule fois les CSS/JS communs ; les CSS/JS spécifiques restent poussés par page, dans le même ordre de cascade qu'à l'origine.
- Rendu public vérifié page par page par captures Playwright avant/après : hauteurs identiques sur les 24 pages inchangées ; la page Contact gagne le formulaire réactivé.
- Le formulaire de contact est protégé par CSRF, pot de miel, limitation à 5 envois/minute par IP et validation serveur.
- Les pages orphelines `services`, `activites` et `realisation` (non liées dans le menu) sont restées telles quelles pour le moment.

## Pipeline GitHub Actions (CI) et déploiement sur le serveur

- **Branches** : `dev` pour le développement, `main` pour la production. La CI GitHub Actions (`.github/workflows/ci.yml`) lance PHPUnit et Pint sur PHP 8.4 à chaque push et pull request sur `dev` et `main`.
- **Déploiement automatique (sans SSH entrant)** : o2switch n'autorise pas les connexions SSH externes, donc le serveur déploie `main` lui-même via le script `deploy.sh` :
  - **cron cPanel** (recommandé) : créer une tâche `*/5 * * * *` (toutes les 5 minutes) avec la commande `cd /home2/kine2562/bcpad_app && ./deploy.sh >> storage/logs/deploy.log 2>&1` ; le script compare `origin/main` au dernier commit déployé (`storage/framework/last_deploy_commit`) et ne fait rien si rien n'a changé ;
  - manuellement depuis **cPanel → Terminal** : `cd ~/bcpad_app && ./deploy.sh` (ajouter `FORCE_DEPLOY=1 ./deploy.sh` pour forcer même sans nouveau commit, par exemple après modification du `.env`).
- **Ce que fait `deploy.sh`** : `git fetch` + `git reset --hard origin/main`, mode maintenance (`errors.503`, remis en ligne automatiquement même en cas d'échec), `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan filament:assets`, `php artisan optimize`, puis `php artisan up`. Le `.env` et `storage/` du serveur ne sont jamais touchés.
- **Accès Git du serveur à GitHub** : créer une **clé de déploiement** dans cPanel Terminal (`ssh-keygen -t ed25519 -C "bcpad-server" -f ~/.ssh/bcpad_github -N ""`), ajouter `~/.ssh/bcpad_github.pub` dans GitHub → dépôt → Settings → **Deploy keys** (lecture seule), puis déclarer la clé pour GitHub dans `~/.ssh/config` (`Host github.com`, `IdentityFile ~/.ssh/bcpad_github`) et ajouter `github.com` dans `~/.ssh/known_hosts` (`ssh-keyscan github.com`). Le dépôt est ensuite cloné dans `/home/<utilisateur>/bcpad_app`.
- **PHP en CLI** : `deploy.sh` cherche automatiquement un binaire PHP ≥ 8.3 (EasyApache `ea-php84`, etc.) ; sinon préciser `PHP_BIN=/chemin/vers/php84 ./deploy.sh`.
- **Premier déploiement** : cloner le dépôt, créer le `.env` (jamais dans Git), `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan bcpad:import-legacy --fresh`, les seeders (`SlideSeeder`, `TeamMemberSeeder`, `PartnerSeeder`, `VideoSeeder`, `GallerySeeder`), `php artisan filament:assets`, puis pointer la racine web de `bcpad-ongd.org` vers `bcpad_app/public`. La tâche cron peut ensuite prendre le relais pour les mises à jour de `main`.

## Déploiement o2switch (à venir)

1. Passer le compte en **PHP 8.3 ou 8.4** (cPanel → Sélectionner une version de PHP → Apply).
2. Faire pointer le domaine sur le dossier `public/` (ou placer le contenu de `public/` à la racine web et le reste de l'application hors webroot).
3. Renseigner `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `DB_*`, `LEGACY_DB_*` le temps de l'import, `MAIL_*` SMTP, `CONTACT_RECIPIENT_EMAIL`).
4. `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan bcpad:import-legacy`, `php artisan db:seed --class=SlideSeeder --force`, `php artisan db:seed --class=TeamMemberSeeder --force`, `php artisan db:seed --class=PartnerSeeder --force`, `php artisan db:seed --class=VideoSeeder --force`, `php artisan db:seed --class=GallerySeeder --force`, `php artisan filament:assets`, puis `php artisan optimize`.
5. S'assurer que `public/img/posts` et `storage/` sont inscriptibles par PHP (uploads, journaux et e-mails).
6. Ne pas déployer `legacy/` ni les fichiers de développement (`tests/`, `node_modules/`, etc.).

## Plan de migration

- [x] **Lot 0** — Sauvegarde, nettoyage du webroot, `.gitignore`, README
- [x] **Lot 1** — Socle Laravel 13 et site public fidèle (layout Blade unique, 20 pages + accueil, redirections 301, captures avant/après)
- [x] **Lot 2** — Blog et données (modèles, migrations, commande d'import, actualités et détail d'article)
- [x] **Lot 3** — Backoffice Filament (auth + 2FA, rôles, articles, médias, vidéos, messages de contact, utilisateurs, réglages, journal d'activité) et formulaire de contact réactivé
- [ ] **Lot 4** — Sécurité, nettoyage, recette
- [ ] **Lot 5** — Mise en ligne o2switch

## Git / GitHub

Dépôt privé, branche `main`. Les identifiants de base de données sont exclus via `.gitignore` ; les assets publiés de Filament (`public/css/filament`, `public/js/filament`, `public/fonts/filament`) sont régénérés au déploiement par `php artisan filament:assets`.

```bash
git add .
git commit -m "..."
git push
```
