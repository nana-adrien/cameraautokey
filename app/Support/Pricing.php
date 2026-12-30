<?php

namespace App\Support;

/**
 * Options du configurateur : identifiants et montants dans config/pricing.php,
 * libellés traduits dans lang/{locale}/pricing.php.
 */
class Pricing
{
    public static function options(): array
    {
        $pricing = config('pricing');

        foreach (['vehicle_types', 'needs', 'key_types', 'desired_keys'] as $group) {
            foreach ($pricing[$group] as $key => $option) {
                $pricing[$group][$key]['label'] = __("pricing.$group.$key.label");
                $pricing[$group][$key]['hint'] = __("pricing.$group.$key.hint");

                if ($group === 'key_types') {
                    $pricing[$group][$key]['tooltip'] = __("pricing.$group.$key.tooltip");
                }
            }
        }

        return $pricing;
    }

    /**
     * Grille par type de clé, réparation de coque comprise : les mêmes prix que sur l'accueil.
     *
     * @return array<string, string> libellé => fourchette
     */
    public static function keyRows(): array
    {
        $rows = [__('home.keys.repair_title') => self::rangeLabel(config('pricing.shell_repair'))];

        foreach (config('pricing.key_types') as $key => $range) {
            $rows[__("pricing.key_types.$key.label")] = self::rangeLabel($range);
        }

        return $rows;
    }

    /**
     * Fourchette de prix affichable : « De 30 000 à 60 000 FCFA », ou « Dès … » sans maximum.
     *
     * @param  array{min: int, max: ?int}  $range
     */
    public static function rangeLabel(array $range): string
    {
        return $range['max'] === null
            ? __('home.keys.price_from', ['min' => Money::fcfa($range['min'])])
            : __('home.keys.price_range', ['min' => str_replace(' FCFA', '', Money::fcfa($range['min'])), 'max' => Money::fcfa($range['max'])]);
    }
}
