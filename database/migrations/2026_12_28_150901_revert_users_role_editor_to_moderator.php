<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rétablit le rôle « modo » (Modérateur) pour les comptes passés en « editeur ».
     */
    public function up(): void
    {
        DB::table('users')->where('role', 'editeur')->update(['role' => 'modo']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->where('role', 'modo')->update(['role' => 'editeur']);
    }
};
