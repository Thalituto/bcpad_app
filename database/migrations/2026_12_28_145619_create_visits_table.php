<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée les statistiques de visites par jour et reprend le compteur historique.
     */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedBigInteger('count')->default(0);
            $table->timestamps();
        });

        // Reprend le total de l'ancien compteur (storage/app/compteur_visites.txt) comme base.
        if (! app()->environment('testing') && Schema::hasTable('settings')) {
            $legacyFile = storage_path('app/compteur_visites.txt');

            if (is_file($legacyFile)) {
                $legacyCount = (int) trim((string) file_get_contents($legacyFile));

                if ($legacyCount > 0) {
                    DB::table('settings')->updateOrInsert(
                        ['key' => 'visits_baseline'],
                        ['value' => (string) $legacyCount, 'created_at' => now(), 'updated_at' => now()],
                    );
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');

        if (Schema::hasTable('settings')) {
            DB::table('settings')->where('key', 'visits_baseline')->delete();
        }
    }
};
