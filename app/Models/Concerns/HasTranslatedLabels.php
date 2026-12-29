<?php

namespace App\Models\Concerns;

/**
 * Libellé lu dans les fichiers de traduction, avec une valeur de secours si la clé n'existe pas.
 */
trait HasTranslatedLabels
{
    protected function translatedLabel(string $key, string $fallback): string
    {
        return __($key) !== $key ? __($key) : $fallback;
    }
}
