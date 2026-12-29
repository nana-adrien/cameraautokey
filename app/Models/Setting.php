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
        // Localisation, déduite du lieu Google Maps choisi dans l'administration (voir App\Support\GoogleMaps).
        // *_place : texte ou lien saisi ; *_map_query : nom à chercher quand la position exacte est inconnue.
        'shop_lat' => '4.0494763',
        'shop_lng' => '9.7013123',
        'shop_maps_url' => 'https://maps.google.com/?cid=13981568319697940457',
        'shop_place' => '',
        'shop_map_query' => '',
        'shop_street_url' => '',
        'garage_address' => 'Ndogsimbi, derrière l’agence Overline Voyages, Douala 5e',
        'garage_hours' => 'Ouvert de 8h00 à 17h30',
        'garage_lat' => '4.061387',
        'garage_lng' => '9.7346894',
        'garage_maps_url' => 'https://maps.google.com/?cid=15614242871044277534',
        'garage_place' => '',
        'garage_map_query' => '',
        'garage_street_url' => '',
        'opening_hours' => 'Ouvert de 8h00 à 18h00',
        'social_facebook' => 'https://www.facebook.com/camerautokeyy/',
        'social_tiktok' => '',
        'social_youtube' => '',
        'social_instagram' => 'https://www.instagram.com/camerautokey/',
        'hero_title' => 'Clé perdue, abîmée ou en un seul exemplaire ?',
        'hero_subtitle' => 'Passez sans rendez-vous à la boutique, ou faites venir un technicien.',
    ];

    /** Réglages internes : jamais mis en cache ni transmis aux pages du site. */
    public const PRIVATE_KEYS = [
        'telegram_enabled', 'telegram_bot_token', 'telegram_chat_id',
        'mailbox_shop_password', 'mailbox_shop_host', 'mailbox_shop_state',
        'mailbox_garage_password', 'mailbox_garage_host', 'mailbox_garage_state',
    ];

    /** Réglages dont la valeur par défaut peut venir du .env : clé => configuration. */
    public const ENV_CONFIG = ['email' => 'services.mailboxes.shop.address', 'garage_email' => 'services.mailboxes.garage.address'];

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

        $values = array_merge(self::DEFAULTS, array_map(self::fallback(...), array_combine($keys = array_keys(self::ENV_CONFIG), $keys)), $stored);

        // Lieu connu par son nom seulement : une ancienne position ne doit pas resservir.
        foreach (['shop', 'garage'] as $place) {
            if ($values["{$place}_map_query"] !== '') {
                $values["{$place}_lat"] = $values["{$place}_lng"] = '';
            }
        }

        return $values;
    }

    /** Valeur utilisée quand rien n'est enregistré dans l'administration : .env, sinon valeur d'origine. */
    public static function fallback(string $key): string
    {
        return (string) (config(self::ENV_CONFIG[$key] ?? '') ?: self::DEFAULTS[$key]);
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

        // Nom, téléphone et e-mail ne se traduisent pas : la valeur enregistrée vaut dans les deux langues.
        return array_merge($values, array_intersect_key(self::en_values(), array_flip(self::TRANSLATABLE)));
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
