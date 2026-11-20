<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->string('excerpt_en', 500)->nullable();
            $table->text('content_en')->nullable();
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->text('description_en')->nullable();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->string('question_en')->nullable();
            $table->text('answer_en')->nullable();
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->text('content_en')->nullable();
        });

        Schema::table('job_offers', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->string('contract_type_en', 60)->nullable();
            $table->string('location_en', 100)->nullable();
            $table->string('summary_en', 500)->nullable();
            $table->text('description_en')->nullable();
            $table->text('requirements_en')->nullable();
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->text('value_en')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('locale', 5)->default('fr');
        });
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['title_en', 'excerpt_en', 'content_en']));
        Schema::table('brands', fn (Blueprint $table) => $table->dropColumn('description_en'));
        Schema::table('faqs', fn (Blueprint $table) => $table->dropColumn(['question_en', 'answer_en']));
        Schema::table('testimonials', fn (Blueprint $table) => $table->dropColumn('content_en'));
        Schema::table('job_offers', fn (Blueprint $table) => $table->dropColumn(['title_en', 'contract_type_en', 'location_en', 'summary_en', 'description_en', 'requirements_en']));
        Schema::table('settings', fn (Blueprint $table) => $table->dropColumn('value_en'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('locale'));
    }
};
