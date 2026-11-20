<?php

use Database\Seeders\EnglishContentSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Remplit la version anglaise du contenu déjà en base (colonnes _en vides uniquement).
     */
    public function up(): void
    {
        (new EnglishContentSeeder)->run();
    }

    /**
     * Les traductions restent en place : elles ne gênent pas un retour arrière.
     */
    public function down(): void
    {
        //
    }
};
