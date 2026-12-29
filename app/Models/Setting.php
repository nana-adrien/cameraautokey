<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const DEFAULTS = [
        'company_name' => 'CAMER AUTO KEY',
        'phone' => '+237 694 02 85 96',
        'phone_secondary' => '',
        'email' => 'camerautokeyy@gmail.com',
        'whatsapp' => '237694028596',
        'address' => 'Boulevard de la République, Akwa (en face de l’ancienne direction de BOCOM), Douala', // boutique Camer Auto Key
        'garage_name' => '3K AUTO SERVICES SARL',
        'garage_phone' => '+237 678 12 00 47',
        'garage_whatsapp' => '237678120047',
        'garage_email' => '',
        // Localisation (coordonnées GPS décimales : latitude, longitude)
        'shop_lat' => '4.0494763',
        'shop_lng' => '9.7013123',
        'shop_maps_url' => 'https://maps.google.com/?cid=13981568319697940457',
        // Vue 360° de TEST (Akwa, à environ 700 m de la boutique) : à remplacer dans l'administration.
        'shop_map_embed' => '',
        'shop_street_enabled' => '1',
        'shop_street_test' => '1',
        'shop_street_url' => '',
        'shop_street_lat' => '4.0485',
        'shop_street_lng' => '9.6950',
        'shop_street_heading' => '326',
        'shop_street_pitch' => '0',
        'garage_address' => 'Ndogsimbi, derrière l’agence Overline Voyages, Douala 5e',
        'garage_hours' => 'Ouvert de 8h00 à 17h30',
        'garage_lat' => '4.061387',
        'garage_lng' => '9.7346894',
        'garage_maps_url' => 'https://maps.google.com/?cid=15614242871044277534',
        // Aucune photo 360° n'existe autour de Ndogsimbi : on réutilise la vue de test d'Akwa.
        'garage_map_embed' => '',
        'garage_street_enabled' => '1',
        'garage_street_test' => '1',
        'garage_street_url' => '',
        'garage_street_lat' => '4.0485',
        'garage_street_lng' => '9.6950',
        'garage_street_heading' => '326',
        'garage_street_pitch' => '0',
        'opening_hours' => 'Ouvert de 8h00 à 18h00',
        'social_facebook' => 'https://www.facebook.com/camerautokeyy/',
        'social_tiktok' => '',
        'social_youtube' => '',
        'social_instagram' => 'https://www.instagram.com/camerautokey/',
        'hero_title' => 'Clé perdue, abîmée ou en un seul exemplaire ?',
        'hero_subtitle' => 'Passez sans rendez-vous à la boutique, ou faites venir un technicien.',
    ];

    /** Réglages internes : jamais mis en cache ni transmis aux pages du site. */
    public const PRIVATE_KEYS = ['telegram_enabled', 'telegram_bot_token', 'telegram_chat_id'];

    /** Réglages dont le texte se traduit (champ EN dans l'administration). */
    public const TRANSLATABLE = ['address', 'garage_address', 'garage_hours', 'opening_hours', 'hero_title', 'hero_subtitle'];

    public const DEFAULTS_EN = [
        'company_name' => 'CAMER AUTO KEY',
        'phone' => '+237 694 02 85 96',
        'email' => 'camerautokeyy@gmail.com',
        'garage_name' => '3K AUTO SERVICES SARL',
        'garage_phone' => '+237 678 12 00 47',
        'address' => 'Boulevard de la République, Akwa (opposite the former BOCOM head office), Douala',
        'garage_address' => 'Ndogsimbi, behind the Overline Voyages agency, Douala 5e',
        'garage_hours' => 'Open from 8:00 am to 5:30 pm',
        'opening_hours' => 'Open from 8:00 am to 6:00 pm',
        'hero_title' => 'Key lost, damaged or down to a single copy?',
        'hero_subtitle' => 'Walk into the shop, or have a technician come to you.',
    ];

    protected $fillable = ['key', 'value', 'value_en'];

    /** @return array<string, string> */
    public static function all_values(): array
    {
        $stored = Cache::rememberForever('settings', function () {
            return static::query()->whereNotIn('key', self::PRIVATE_KEYS)->pluck('value', 'key')->filter(fn ($value) => filled($value))->all();
        });

        return array_merge(self::DEFAULTS, $stored);
    }

    public static function get(string $key): string
    {
        return (string) (self::all_values()[$key] ?? '');
    }

    /** Réglage interne (voir PRIVATE_KEYS), lu directement en base. */
    public static function private(string $key): string
    {
        return (string) static::query()->where('key', $key)->value('value');
    }

    /**
     * Vue Street View d'une adresse, pour partials/location-card.
     *
     * @param  'shop'|'garage'  $place
     * @return array{enabled: bool, test: bool, embed_url: string, lat: string, lng: string, heading: string, pitch: string}
     */
    public static function streetView(string $place): array
    {
        $values = self::all_values();

        return [
            'enabled' => $values["{$place}_street_enabled"] === '1',
            'test' => $values["{$place}_street_test"] === '1',
            'embed_url' => $values["{$place}_street_url"],
            'lat' => $values["{$place}_street_lat"],
            'lng' => $values["{$place}_street_lng"],
            'heading' => $values["{$place}_street_heading"],
            'pitch' => $values["{$place}_street_pitch"],
        ];
    }

    /**
     * Réglages traduits dans la langue courante (l'anglais retombe sur le
     * français quand la traduction n'a pas été saisie).
     *
     * @return array<string, string>
     */
    public static function translated_values(): array
    {
        $values = self::all_values();

        if (app()->getLocale() === 'fr') {
            return $values;
        }

        return array_merge($values, self::en_values());
    }

    public static function translated(string $key): string
    {
        return (string) (self::translated_values()[$key] ?? '');
    }

    /** @return array<string, string> */
    public static function en_values(): array
    {
        return Cache::rememberForever('settings_en', function () {
            return array_filter(
                array_merge(self::DEFAULTS_EN, static::query()->pluck('value_en', 'key')->filter()->all()),
                fn ($value) => filled($value),
            );
        });
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('settings');
            Cache::forget('settings_en');
        });
        static::deleted(function () {
            Cache::forget('settings');
            Cache::forget('settings_en');
        });
    }
}
