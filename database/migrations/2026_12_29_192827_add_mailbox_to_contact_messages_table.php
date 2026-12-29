<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('mailbox', 20)->nullable(); // shop | garage : boîte e-mail d'arrivée
            $table->string('external_id', 64)->nullable()->unique(); // évite d'importer deux fois le même e-mail
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropUnique(['external_id']);
            $table->dropColumn(['mailbox', 'external_id']);
        });
    }
};
