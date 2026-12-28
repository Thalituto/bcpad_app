<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[Signature('bcpad:import-legacy {--fresh : Vide les tables users et posts avant import}')]
#[Description('Importe les comptes admin et les articles depuis la base legacy (connexion "legacy")')]
class ImportLegacyContent extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $legacy = DB::connection('legacy');

        if ($this->option('fresh')) {
            DB::table('posts')->delete();
            DB::table('users')->whereIn('role', [User::ROLE_SUPERADMIN, User::ROLE_ADMIN, User::ROLE_MODO])->delete();
        }

        DB::transaction(function () use ($legacy): void {
            $usersByEmail = [];
            $defaultAuthorId = null;
            $superAdminId = null;

            foreach ($legacy->table('admins')->orderBy('id')->get() as $admin) {
                $email = Str::lower(trim((string) $admin->email));

                $user = User::query()->firstOrNew(['email' => $email]);
                $user->name = $this->decode((string) $admin->name);
                $user->role = $admin->role === User::ROLE_ADMIN
                    ? ($superAdminId === null ? User::ROLE_SUPERADMIN : User::ROLE_ADMIN)
                    : User::ROLE_MODO;

                if (! $user->exists || (string) $admin->password !== '') {
                    $user->password = (string) $admin->password !== ''
                        ? (string) $admin->password
                        : Str::password(24);
                }

                $user->save();
                $usersByEmail[$email] = $user->id;

                if ($user->isSuperAdmin()) {
                    $superAdminId = $user->id;
                }

                if ($user->isAdmin()) {
                    $defaultAuthorId ??= $user->id;
                }
            }

            $this->info(sprintf('Comptes importés : %d', count($usersByEmail)));

            $imported = 0;

            foreach ($legacy->table('posts')->orderBy('id')->get() as $row) {
                $email = Str::lower(trim((string) $row->writer));

                $post = Post::query()->find($row->id) ?? new Post;
                $post->id = $row->id;
                $post->fill([
                    'title' => $this->decode((string) $row->title),
                    'content' => $this->decode((string) $row->content),
                    'image' => (string) $row->image !== '' ? (string) $row->image : 'post.png',
                    'user_id' => $usersByEmail[$email] ?? $defaultAuthorId,
                    'writer_email' => (string) $row->writer !== '' ? (string) $row->writer : null,
                    'published' => (bool) $row->posted,
                    'published_at' => $row->date,
                ]);
                $post->save();

                $imported++;
            }

            $this->info(sprintf('Articles importés : %d', $imported));
        });

        return self::SUCCESS;
    }

    /**
     * Décode les entités HTML héritées du formulaire d'administration legacy.
     */
    private function decode(string $value): string
    {
        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
