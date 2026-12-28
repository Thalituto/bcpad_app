<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Garantit qu'il n'existe qu'un seul compte « superadmin » (le plus ancien).
     */
    public function up(): void
    {
        $superAdmins = DB::table('users')
            ->where('role', 'superadmin')
            ->orderBy('id')
            ->pluck('id');

        if ($superAdmins->count() > 1) {
            DB::table('users')
                ->whereIn('id', $superAdmins->slice(1)->all())
                ->update(['role' => 'admin']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Aucune donnée à restaurer : il ne doit jamais y avoir plusieurs super administrateurs.
    }
};
