<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Entreprise concernée par l'avis : boutique de clés (cak, avis existants) ou garage (3k). */
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('company', 10)->default('cak');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', fn (Blueprint $table) => $table->dropColumn('company'));
    }
};
