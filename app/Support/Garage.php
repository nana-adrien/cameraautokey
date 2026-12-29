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
    /** Pages communes aux deux entreprises : « ?entreprise=3k » les affiche avec le menu du garage. */
    public const SHARED_ROUTES = ['contact', 'careers.index', 'about', 'professionals', 'become-technician', 'legal'];

    /** Domaine propre au garage (GARAGE_DOMAIN), ou null s'il reste sur le site de la boutique. */
    public static function domain(): ?string
    {
        $domain = preg_replace('#^(https?://)?(www\.)?|/.*$#', '', strtolower(trim((string) config('garage.domain'))));

        return $domain !== '' && $domain !== self::shopHost() ? $domain : null;
    }

    /** Domaine de la boutique de clés, tiré de APP_URL. */
    public static function shopHost(): string
    {
        return preg_replace('/^www\./', '', (string) parse_url((string) config('app.url'), PHP_URL_HOST));
    }

    /**
     * La page affichée appartient-elle au garage 3K ? Pages du garage
     * (adresses inconnues comprises), pages communes ouvertes depuis 3K, offres d'emploi du garage.
     */
    public static function isCurrent(Request $request): bool
    {
        return $request->getHost() === self::domain() || self::concerns($request);
    }

    /** Le contenu demandé est-il celui du garage, quel que soit le domaine ? */
    public static function concerns(Request $request): bool
    {
        if ($request->routeIs('garage', 'garage.*') || $request->is('garage-3k-auto-services/*')) {
            return true;
        }

        if ($request->routeIs(self::SHARED_ROUTES)) {
            return $request->query('entreprise') === '3k';
        }

        $offer = $request->route('jobOffer');

        return $offer instanceof JobOffer && $offer->company === '3k';
    }

    /**
     * Adresse d'une page commune aux deux entreprises (voir SHARED_ROUTES), en gardant
     * le menu de l'entreprise affichée.
     *
     * @param  value-of<self::SHARED_ROUTES>  $name
     */
    public static function sharedRoute(string $name): string
    {
        return route($name, self::isCurrent(request()) ? ['entreprise' => '3k'] : []);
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

    /**
     * Photos du garage : travaux réalisés (work), puis atelier et équipe (workshop).
     *
     * @return array<string, array<int, array{file: string, caption: string, service: ?string}>>
     */
    public static function gallery(): array
    {
        return array_map(fn (array $photos): array => array_map(fn (array $photo): array => [
            'file' => $photo[0],
            'caption' => __('garage.page.captions.'.$photo[1]),
            'service' => $photo[2],
        ], $photos), config('garage.gallery'));
    }

    /** @return array<int, array{0:string, 1:string}> */
    public static function faqs(): array
    {
        return __('garage.faqs');
    }
}
