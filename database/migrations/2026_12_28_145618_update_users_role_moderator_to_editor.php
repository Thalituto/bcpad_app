<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Renomme le rôle « modo » en « editeur » (Éditeur).
     */
    public function up(): void
    {
        DB::table('users')->where('role', 'modo')->update(['role' => 'editeur']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->where('role', 'editeur')->update(['role' => 'modo']);
    }
};
