<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('brand_model');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('plate')->nullable();
            $table->string('service')->nullable(); // clé de config/garage.php
            $table->date('preferred_date')->nullable();
            $table->string('preferred_period')->nullable(); // morning | afternoon
            $table->text('message')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
