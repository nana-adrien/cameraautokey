<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Éléments reçus par l'administration (messages, candidatures) : non lus tant
 * que read_at est vide, marqués comme lus à la première ouverture.
 */
trait HasReadStatus
{
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function markAsRead(): void
    {
        if (! $this->read_at) {
            $this->update(['read_at' => now()]);
        }
    }
}
