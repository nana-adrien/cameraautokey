<?php

namespace App\Console\Commands;

use App\Services\VisitStatistics;
use Illuminate\Console\Command;

class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune {--days= : Durée de conservation en jours}';

    protected $description = 'Efface le détail des visites plus anciennes que la durée de conservation et garde leurs totaux par jour.';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('analytics.retention_days', 365));
        $before = now()->subDays($days)->startOfDay();

        $deleted = VisitStatistics::archiveBefore($before);

        $this->info($deleted.' visite(s) supprimée(s) avant le '.$before->format('d/m/Y').'.');

        return self::SUCCESS;
    }
}
