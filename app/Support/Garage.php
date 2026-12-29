<?php

namespace App\Support;

use App\Models\JobOffer;
use Illuminate\Http\Request;

/**
 * Prestations du garage 3K : photos et icônes dans config/garage.php,
 * textes traduits dans lang/{locale}/garage.php.
 */
class Garage
{
    /**
     * La page affichée appartient-elle au garage 3K ? Pages du garage
     * (adresses inconnues comprises), liste de recrutement filtrée sur 3K et offres d'emploi du garage.
     */
    public static function isCurrent(Request $request): bool
    {
        if ($request->routeIs('garage', 'garage.*') || $request->is('garage-3k-auto-services/*')) {
            return true;
        }

        if ($request->routeIs('careers.index')) {
            return $request->query('entreprise') === '3k';
        }

        $offer = $request->route('jobOffer');

        return $offer instanceof JobOffer && $offer->company === '3k';
    }

    /** @return array<string, array<string, mixed>> */
    public static function services(): array
    {
        $services = config('garage.services');

        foreach ($services as $slug => $service) {
            $services[$slug]['title'] = __("garage.services.$slug.title");
            $services[$slug]['seo_title'] = __("garage.services.$slug.seo_title");
            $services[$slug]['excerpt'] = __("garage.services.$slug.excerpt");
            $services[$slug]['intro'] = __("garage.services.$slug.intro");
            $services[$slug]['points'] = __("garage.services.$slug.points");
        }

        return $services;
    }

    public static function service(string $slug): ?array
    {
        return self::services()[$slug] ?? null;
    }

    public static function slugs(): array
    {
        return array_keys(config('garage.services'));
    }

    /** @return array<int, array{0:string, 1:string}> */
    public static function faqs(): array
    {
        return __('garage.faqs');
    }
}
