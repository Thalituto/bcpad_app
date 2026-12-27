# BCPAD — Site vitrine et backoffice

Bureau de Coordination des Projets et d'Appui aux Actions de Développement (BCPAD-CEC).
Ce dépôt contient le site vitrine et son backoffice, en cours de migration vers Laravel.

## État actuel (legacy PHP natif)

| Dossier / fichier | Rôle |
|---|---|
| `index.php` | Routeur `?page=xxx` (liste blanche sur `Pages/`) |
| `Pages/` | 25 pages (22 statiques, + `home`, `blog`, `post` dynamiques) |
| `functions/` | Connexion PDO et requêtes du blog |
| `bodybcpadcorps/` | `topbar.php` et `footer.php` partagés |
| `assets/`, `assetsgallery/`, `img/`, `css/`, `js/`, `font/` | Ressources front |
| `bcpadmin/` | Backoffice actuel (articles + comptes, rôles admin/modo) |
| `adminbcall/` | Ancien backoffice (archive de référence, hors périmètre de migration, non fonctionnel) |

- `Pages/Message.php` n'est jamais inclus et `Pages/mail.php` est cassé : le formulaire de contact est désactivé.
- Les pages de `Pages/` embarquent chacune un document HTML complet, inclus dans celui de `index.php` (HTML imbriqué, CSS/JS dupliqués). La migration corrigera cela sans changer le rendu.

## Cible

- **Laravel 13 + Filament 5** (php 8.3/8.4), ou **Laravel 10 + Filament 3** si la production reste en PHP 8.1.
- Site public : Blade, rendu identique à l'existant, anciennes URLs `?page=xxx` redirigées en 301.
- Backoffice : Filament, thème aux couleurs du BCPAD (orange `#F27420`, bleu `#021A47`).
- Base de référence : `kine2562_bcpaddatabase.sql` (tables `admins`, `posts`, `comments`, `Videochaine`).

## Plan de migration

- [x] **Lot 0** — Sauvegarde, nettoyage du webroot, `.gitignore`, README
- [ ] **Lot 1** — Socle Laravel et site public fidèle (layout Blade unique, 22 pages, redirections 301, captures avant/après)
- [ ] **Lot 2** — Blog et données (modèles, migrations, import des articles et images)
- [ ] **Lot 3** — Backoffice Filament (auth, rôles, articles, médias, vidéos, messages, utilisateurs, réglages)
- [ ] **Lot 4** — Sécurité, nettoyage, recette
- [ ] **Lot 5** — Mise en ligne o2switch

## Git / GitHub

Dépôt privé, branche `main`. Les identifiants de base de données sont exclus via `.gitignore` (voir la section « Secrets »).

```bash
git init -b main
git add .
git commit -m "chore: baseline site vitrine et backoffice legacy"
git remote add origin <URL_DU_DEPOT_GITHUB>
git push -u origin main
```

## Sauvegarde

La sauvegarde du code legacy (hors médias) et les fichiers retirés du webroot se trouvent dans
`../bcpad_app_backup_2026-12-27/`.
