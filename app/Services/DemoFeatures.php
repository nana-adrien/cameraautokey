<?php

namespace App\Services;

use Illuminate\Support\Facades\Lang;

class DemoFeatures
{
    /**
     * Indique si une fonctionnalité est encore verrouillée dans la version de démonstration.
     */
    public static function isLocked(string $feature): bool
    {
        return in_array($feature, config('demo.locked', []), true);
    }

    /**
     * Libellé lisible d'une fonctionnalité.
     */
    public static function label(string $feature): string
    {
        $key = "pages.locked.features.$feature";

        // Libellé traduit si la langue le prévoit, sinon le libellé français de config/demo.php.
        return Lang::hasForLocale($key) ? __($key) : config("demo.features.$feature", $feature);
    }
}
