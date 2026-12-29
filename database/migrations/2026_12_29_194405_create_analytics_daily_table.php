<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Totaux par jour des visites effacées après la durée de conservation :
 * uniquement des nombres, aucune donnée sur les visiteurs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_daily', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('metric', 20);
            $table->string('label', 120)->default('');
            $table->unsignedInteger('total')->default(0);
            $table->unsignedBigInteger('duration_ms')->default(0);
            $table->unsignedInteger('timed')->default(0);
            $table->unique(['day', 'metric', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_daily');
    }
};
