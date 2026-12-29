<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Collection;

/** Répartition des demandes par statut, avec la même couleur par statut sur toutes les pages. */
class OrderStatusChart
{
    private const COLORS = [
        'pending' => 'var(--viz-4)',
        'assigned' => 'var(--viz-1)',
        'in_progress' => 'var(--viz-5)',
        'completed' => 'var(--viz-6)',
        'cancelled' => 'var(--viz-other)',
    ];

    /**
     * @param  Collection<string, int>  $totals
     * @return list<array{label: string, value: int, color: string, url: string}>
     */
    public static function items(Collection $totals): array
    {
        return array_map(fn (string $status): array => [
            'label' => __('common.orders.statuses.'.$status),
            'value' => (int) ($totals[$status] ?? 0),
            'color' => self::COLORS[$status],
            'url' => route('admin.orders.index', ['status' => $status]),
        ], array_keys(Order::STATUSES));
    }
}
