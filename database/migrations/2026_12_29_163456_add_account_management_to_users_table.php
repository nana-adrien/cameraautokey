<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor');
            $table->boolean('is_active')->default(true);
            $table->string('pending_email')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });

        // Les comptes existants gardent tous leurs droits et ne sont pas bloqués
        // par la nouvelle vérification d'e-mail.
        DB::table('users')->where('is_admin', true)->update(['role' => 'admin']);
        DB::table('users')->where('is_admin', true)->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['role', 'is_active', 'pending_email', 'last_login_at']));
    }
};
