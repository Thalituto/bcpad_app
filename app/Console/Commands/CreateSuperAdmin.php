<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateSuperAdmin extends Command
{
    /**
     * @var string
     */
    protected $signature = 'bcpad:superadmin
        {email? : Adresse e-mail du compte super administrateur}
        {--name= : Nom complet (si le compte doit être créé)}
        {--password= : Mot de passe (si le compte doit être créé ; sinon demandé ou généré)}
        {--transfer : Transférer le rôle de super administrateur si un autre compte le détient déjà}';

    /**
     * @var string
     */
    protected $description = "Crée ou promeut l'unique compte super administrateur du backoffice";

    public function handle(): int
    {
        $email = Str::lower(trim((string) ($this->argument('email') ?? ($this->input->isInteractive() ? $this->ask('Adresse e-mail du super administrateur') : ''))));

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Adresse e-mail invalide.');

            return self::FAILURE;
        }

        $target = User::query()->where('email', $email)->first();
        $currentSuperAdmin = User::query()->where('role', User::ROLE_SUPERADMIN)->first();

        if ($target?->isSuperAdmin()) {
            $this->info("Le compte {$email} est déjà super administrateur.");

            return self::SUCCESS;
        }

        $transfer = (bool) $this->option('transfer');

        if ($currentSuperAdmin && ! $transfer) {
            $this->error("Un super administrateur existe déjà : {$currentSuperAdmin->email}.");
            $this->line('Il ne peut y avoir qu’un seul super administrateur. Utilisez --transfer pour déplacer le rôle vers ce compte.');

            return self::FAILURE;
        }

        $created = false;
        $generatedPassword = null;

        if (! $target) {
            $name = trim((string) $this->option('name'));

            if ($name === '') {
                $name = $this->input->isInteractive()
                    ? trim((string) $this->ask('Nom complet'))
                    : 'Super administrateur';
            }

            $password = (string) $this->option('password');

            if ($password === '') {
                if ($this->input->isInteractive()) {
                    $password = (string) $this->secret('Mot de passe (8 caractères minimum)');
                } else {
                    $password = Str::password(14);
                    $generatedPassword = $password;
                }
            }

            if (strlen($password) < 8) {
                $this->error('Le mot de passe doit contenir au moins 8 caractères.');

                return self::FAILURE;
            }

            $target = User::query()->create([
                'name' => $name !== '' ? $name : 'Super administrateur',
                'email' => $email,
                'password' => $password,
                'role' => $currentSuperAdmin ? User::ROLE_MODO : User::ROLE_SUPERADMIN,
            ]);

            $created = true;
        }

        if ($currentSuperAdmin) {
            DB::transaction(function () use ($currentSuperAdmin, $target): void {
                DB::table('users')->where('id', $currentSuperAdmin->getKey())->update(['role' => User::ROLE_ADMIN]);
                DB::table('users')->where('id', $target->getKey())->update(['role' => User::ROLE_SUPERADMIN]);
            });

            $this->info("Rôle de super administrateur transféré de {$currentSuperAdmin->email} à {$target->email}.");
        } elseif ($target->role !== User::ROLE_SUPERADMIN) {
            $target->role = User::ROLE_SUPERADMIN;
            $target->save();

            $this->info("Le compte {$target->email} est maintenant super administrateur.");
        }

        if ($created && $generatedPassword !== null) {
            $this->line("Compte créé : {$target->email}");
            $this->warn("Mot de passe généré (affiché une seule fois) : {$generatedPassword}");
        } elseif ($created) {
            $this->line("Compte créé : {$target->email}");
        }

        return self::SUCCESS;
    }
}
