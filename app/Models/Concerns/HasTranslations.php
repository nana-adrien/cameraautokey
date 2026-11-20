<?php

namespace App\Models\Concerns;

/**
 * Champs traduits stockés en colonnes suffixées (_en), le français restant
 * la colonne de référence.
 */
trait HasTranslations
{
    public function tr(string $field): string
    {
        $locale = app()->getLocale();

        if ($locale !== 'fr' && in_array($locale, config('localization.supported'), true)) {
            $translated = $this->getAttribute($field.'_'.$locale);

            if (filled($translated)) {
                return (string) $translated;
            }
        }

        return (string) ($this->getAttribute($field) ?? '');
    }
}
