<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('analytics_visits', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable()->index();
        });

        // Visites déjà enregistrées : un temps passé ou une action de formulaire prouve un vrai navigateur.
        DB::table('analytics_visits')
            ->where(fn ($visit) => $visit
                ->whereExists(fn ($query) => $query->from('analytics_page_views')
                    ->whereColumn('analytics_page_views.visit_id', 'analytics_visits.id')->whereNotNull('duration_ms'))
                ->orWhereExists(fn ($query) => $query->from('analytics_events')
                    ->whereColumn('analytics_events.visit_id', 'analytics_visits.id')))
            ->update(['confirmed_at' => DB::raw('last_seen_at')]);
    }

    public function down(): void
    {
        Schema::table('analytics_visits', function (Blueprint $table) {
            $table->dropIndex(['confirmed_at']);
            $table->dropColumn('confirmed_at');
        });
    }
};
