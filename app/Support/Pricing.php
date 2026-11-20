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
}
