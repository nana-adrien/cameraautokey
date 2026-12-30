<?php

namespace App\Support;

use App\Models\Brand;
use App\Models\JobOffer;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * Données structurées schema.org (JSON-LD) pour Google :
 * les deux entreprises (boutique de clés + garage), le site, le fil d'Ariane,
 * les prestations et la FAQ.
 */
class Seo
{
    public static function json(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }

    /** CAMER AUTO KEY — boutique de clés (Akwa). */
    public static function shop(): array
    {
        $s = Setting::translated_values();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => ['Locksmith', 'AutomotiveBusiness'],
            '@id' => route('home').'#camer-auto-key',
            'name' => $s['company_name'],
            'description' => __('seo.shop.description'),
            'url' => route('home'),
            'logo' => asset('images/logo-camer-auto-key.png'),
            'image' => [asset('images/og/camer-auto-key.jpg'), asset('images/photos/facade-camer-auto-key.webp')],
            'telephone' => self::phone($s['phone']),
            'email' => $s['email'] ?: null,
            'address' => self::address($s['address']),
            'geo' => self::geo($s['shop_lat'], $s['shop_lng']),
            'hasMap' => $s['shop_maps_url'] ?: null,
            'areaServed' => self::areaServed(),
            'currenciesAccepted' => 'XAF',
            'paymentAccepted' => __('seo.shop.payment'),
            'priceRange' => __('seo.shop.price_range'),
            'sameAs' => self::sameAs($s),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => __('seo.shop.catalog'),
                'itemListElement' => Service::active()->get()->map(fn (Service $service) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $service->tr('title'), 'url' => route('services.show', $service)],
                    'priceSpecification' => ['@type' => 'PriceSpecification', 'minPrice' => $service->price_from, 'priceCurrency' => 'XAF'],
                ])->all(),
            ],
        ]);
    }

    /** 3K AUTO SERVICES — garage (Ndogsimbi). */
    public static function garage(): array
    {
        $s = Setting::translated_values();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'AutoRepair',
            '@id' => route('garage').'#3k-auto-services',
            'name' => $s['garage_name'],
            'description' => __('seo.garage.description'),
            'url' => route('garage'),
            'logo' => asset('images/logo-3k-auto-services.webp'),
            'image' => [asset('images/og/3k-auto-services.jpg'), asset('images/photos/cour-garage.webp')],
            'telephone' => self::phone($s['garage_phone']),
            'email' => $s['garage_email'] ?: null,
            'address' => self::address($s['garage_address']),
            'geo' => self::geo($s['garage_lat'], $s['garage_lng']),
            'hasMap' => $s['garage_maps_url'] ?: null,
            'areaServed' => self::areaServed(),
            'currenciesAccepted' => 'XAF',
            'paymentAccepted' => __('seo.garage.payment'),
            'makesOffer' => collect(Garage::services())
                ->map(fn ($gs, $slug) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $gs['title'], 'url' => route('garage.service', $slug)]])
                ->values()->all(),
            'sameAs' => array_values(array_filter([$s['garage_maps_url'] ?? null])) ?: null,
        ]);
    }

    /** Nom du site affiché par Google : une fiche par domaine. */
    public static function garageWebsite(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => route('garage').'#website',
            'name' => Setting::get('garage_name'),
            'url' => route('garage'),
            'inLanguage' => app()->getLocale() === 'fr' ? 'fr-CM' : 'en-CM',
            'publisher' => ['@id' => route('garage').'#3k-auto-services'],
        ];
    }

    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => route('home').'#website',
            'name' => Setting::get('company_name'),
            'url' => route('home'),
            'inLanguage' => app()->getLocale() === 'fr' ? 'fr-CM' : 'en-CM',
            'publisher' => ['@id' => route('home').'#camer-auto-key'],
        ];
    }

    /**
     * @param  array<int, array{0:string, 1:?string}>  $items  [libellé, url] — le dernier élément est la page courante
     * @param  array{0:string, 1:string}|null  $root  racine (par défaut : accueil du site des clés)
     */
    public static function breadcrumb(array $items, ?array $root = null): array
    {
        $items = array_merge([$root ?? [__('common.nav.home'), route('home')]], $items);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item[0],
                'item' => $item[1] ?? url()->current(),
            ]))->all(),
        ];
    }

    public static function service(string $name, string $description, ?int $priceFrom = null): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $name,
            'description' => $description,
            'serviceType' => __('seo.service.service_type'),
            'provider' => ['@id' => route('home').'#camer-auto-key'],
            'areaServed' => self::areaServed(),
            'url' => url()->current(),
            'offers' => $priceFrom ? ['@type' => 'Offer', 'priceCurrency' => 'XAF', 'price' => $priceFrom, 'description' => __('seo.service.price_note')] : null,
        ]);
    }

    public static function brandService(Brand $brand): array
    {
        return self::service(__('seo.brand.service_name', ['brand' => $brand->name]), $brand->tr('description'));
    }

    /** Prestation du garage : fournie par 3K Auto Services. */
    public static function garageService(array $service): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['seo_title'],
            'description' => $service['excerpt'],
            'serviceType' => $service['title'],
            'provider' => ['@id' => route('garage').'#3k-auto-services'],
            'areaServed' => self::areaServed(),
            'url' => url()->current(),
        ];
    }

    /** Offre d'emploi, pour l'affichage dans la recherche d'emplois de Google. */
    public static function jobPosting(JobOffer $offer): array
    {
        $isGarage = $offer->company === '3k';
        $paragraphs = collect([$offer->tr('summary'), ...explode("\n", $offer->tr('description')."\n".$offer->tr('requirements'))])
            ->map(fn (string $line): string => trim($line))->filter()
            ->map(fn (string $line): string => '<p>'.e($line).'</p>');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => $offer->tr('title'),
            'description' => $paragraphs->implode(''),
            'datePosted' => $offer->created_at->toDateString(),
            'validThrough' => $offer->closes_at?->endOfDay()->toAtomString(),
            'employmentType' => match (true) {
                (bool) preg_match('/stage/i', $offer->contract_type) => 'INTERN',
                (bool) preg_match('/prestataire|freelance/i', $offer->contract_type) => 'CONTRACTOR',
                (bool) preg_match('/\bCDD\b/i', $offer->contract_type) => 'TEMPORARY',
                default => null,
            },
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => Setting::get($isGarage ? 'garage_name' : 'company_name'),
                'sameAs' => $isGarage ? route('garage') : route('home'),
                'logo' => asset($isGarage ? 'images/logo-3k-auto-services-160.png' : 'images/logo-camer-auto-key.png'),
            ],
            'jobLocation' => [
                '@type' => 'Place',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $offer->location, 'addressCountry' => 'CM'],
            ],
            'directApply' => true,
            'url' => url()->current(),
        ]);
    }

    /** @param array<int, array{0:string, 1:string}> $faqs [question, réponse] */
    public static function faqFromArray(array $faqs): array
    {
        return self::faq(collect($faqs)->map(fn ($f) => (object) ['question' => $f[0], 'answer' => $f[1]]));
    }

    public static function faq(Collection $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => method_exists($faq, 'tr') ? $faq->tr('question') : $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => method_exists($faq, 'tr') ? $faq->tr('answer') : $faq->answer],
            ])->all(),
        ];
    }

    private static function address(string $street): array
    {
        return [
            '@type' => 'PostalAddress',
            'streetAddress' => $street,
            'addressLocality' => 'Douala',
            'addressRegion' => 'Littoral',
            'addressCountry' => 'CM',
        ];
    }

    private static function geo(string $lat, string $lng): ?array
    {
        return is_numeric($lat) && is_numeric($lng)
            ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lng]
            : null;
    }

    private static function areaServed(): array
    {
        return [
            ['@type' => 'City', 'name' => 'Douala'],
            ['@type' => 'City', 'name' => 'Yaoundé'],
            ['@type' => 'Country', 'name' => 'Cameroun'],
        ];
    }

    private static function phone(string $phone): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', $phone);

        return $digits !== '' ? $digits : null;
    }

    private static function sameAs(array $s): ?array
    {
        $links = array_values(array_filter([
            $s['social_facebook'] ?? '', $s['social_instagram'] ?? '', $s['social_tiktok'] ?? '', $s['social_youtube'] ?? '',
        ], fn ($url) => str_starts_with((string) $url, 'http')));

        return $links ?: null;
    }
}
