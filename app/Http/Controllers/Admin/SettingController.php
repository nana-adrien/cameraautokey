<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\GoogleMaps;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Pages de réglages (sous-menus de « Paramètres »), chacune avec ses blocs de champs. */
    public const SECTIONS = [
        'shop' => [
            'shop' => ['company_name', 'phone', 'phone_secondary', 'email', 'whatsapp', 'address', 'opening_hours'],
            'shop_map' => ['shop_lat', 'shop_lng', 'shop_maps_url', 'shop_map_embed'],
            'shop_street' => ['shop_street_enabled', 'shop_street_test', 'shop_street_url', 'shop_street_lat', 'shop_street_lng', 'shop_street_heading', 'shop_street_pitch'],
            'social' => ['social_facebook', 'social_tiktok', 'social_youtube', 'social_instagram'],
        ],
        'garage' => [
            'garage' => ['garage_name', 'garage_phone', 'garage_email', 'garage_whatsapp', 'garage_address', 'garage_hours'],
            'garage_map' => ['garage_lat', 'garage_lng', 'garage_maps_url', 'garage_map_embed'],
            'garage_street' => ['garage_street_enabled', 'garage_street_test', 'garage_street_url', 'garage_street_lat', 'garage_street_lng', 'garage_street_heading', 'garage_street_pitch'],
        ],
        'home' => [
            'home' => ['hero_title', 'hero_subtitle'],
        ],
    ];

    /** Réglages affichés sous forme de case à cocher. */
    public const SWITCHES = ['shop_street_enabled', 'shop_street_test', 'garage_street_enabled', 'garage_street_test'];

    public function edit(string $section = 'shop'): View
    {
        return view('admin.settings.section', [
            'section' => $section,
            'groups' => self::SECTIONS[$section],
            'switches' => self::SWITCHES,
            'values' => Setting::all_values(),
            'englishValues' => Setting::query()->whereIn('key', Setting::TRANSLATABLE)->pluck('value_en', 'key')->all(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $keys = array_merge(...array_values(self::SECTIONS[$section]));

        if ($section !== 'home') {
            $this->readGoogleMapsFields($request, $section);
        }

        $validated = $request->validate($this->rules($keys), [
            'shop_map_embed.regex' => __('admin.settings.embed_invalid'),
            'garage_map_embed.regex' => __('admin.settings.embed_invalid'),
            'shop_street_url.regex' => __('admin.settings.street_invalid'),
            'garage_street_url.regex' => __('admin.settings.street_invalid'),
        ], (array) __('admin.settings.labels'));
        $english = $validated['en'] ?? [];
        unset($validated['en']);

        foreach ($validated as $key => $value) {
            $attributes = ['value' => $value];

            if (in_array($key, Setting::TRANSLATABLE, true)) {
                $attributes['value_en'] = $english[$key] ?? null;
            }

            Setting::updateOrCreate(['key' => $key], $attributes);
        }

        return back()->with('success', __('admin.settings.saved'));
    }

    /**
     * Accepte le code <iframe> de Google Maps, et déduit la position et l'orientation
     * quand on colle un simple lien Street View.
     */
    private function readGoogleMapsFields(Request $request, string $place): void
    {
        foreach (["{$place}_map_embed", "{$place}_street_url"] as $key) {
            if ($request->has($key) && is_string($request->input($key))) {
                $request->merge([$key => GoogleMaps::embedUrl($request->input($key))]);
            }
        }

        $streetUrl = $request->input("{$place}_street_url");
        $panorama = is_string($streetUrl) ? GoogleMaps::panorama($streetUrl) : null;

        if ($panorama !== null) {
            $request->merge([
                "{$place}_street_url" => null,
                "{$place}_street_lat" => $panorama['lat'],
                "{$place}_street_lng" => $panorama['lng'],
                "{$place}_street_heading" => $panorama['heading'],
                "{$place}_street_pitch" => $panorama['pitch'],
            ]);
        }
    }

    /**
     * Règles des seuls champs de la page enregistrée.
     *
     * @param  array<int, string>  $keys
     * @return array<string, array<int, string>>
     */
    private function rules(array $keys): array
    {
        $rules = array_fill_keys($keys, ['nullable', 'string', 'max:300']);
        $rules['email'] = ['required', 'email'];
        $rules['garage_email'] = ['nullable', 'email'];
        $rules['company_name'] = ['required', 'string', 'max:100'];

        foreach (['shop', 'garage'] as $place) {
            foreach (["{$place}_lat", "{$place}_street_lat"] as $key) {
                $rules[$key] = ['nullable', 'numeric', 'between:-90,90'];
            }
            foreach (["{$place}_lng", "{$place}_street_lng"] as $key) {
                $rules[$key] = ['nullable', 'numeric', 'between:-180,180'];
            }
            $rules["{$place}_maps_url"] = ['nullable', 'url:http,https', 'max:300'];
            $rules["{$place}_map_embed"] = ['nullable', 'string', 'max:2000', 'regex:'.GoogleMaps::EMBED_PATTERN];
            $rules["{$place}_street_url"] = ['nullable', 'string', 'max:2000', 'regex:'.GoogleMaps::EMBED_PATTERN];
            $rules["{$place}_street_heading"] = ['nullable', 'numeric', 'between:0,360'];
            $rules["{$place}_street_pitch"] = ['nullable', 'numeric', 'between:-90,90'];
        }

        foreach (self::SWITCHES as $key) {
            $rules[$key] = ['sometimes', 'in:0,1'];
        }

        $rules = array_intersect_key($rules, array_flip($keys));

        foreach (array_intersect(Setting::TRANSLATABLE, $keys) as $key) {
            $rules['en.'.$key] = ['nullable', 'string', 'max:300'];
        }

        return $rules;
    }
}
