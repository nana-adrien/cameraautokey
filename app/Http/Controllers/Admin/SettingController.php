<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\GoogleMaps;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Pages de réglages (sous-menus de « Paramètres »), chacune avec ses blocs de champs. */
    public const SECTIONS = [
        'shop' => [
            'shop' => ['company_name', 'phone', 'phone_secondary', 'email', 'whatsapp', 'address', 'opening_hours'],
            'shop_map' => ['shop_place', 'shop_street_url'],
            'social' => ['social_facebook', 'social_tiktok', 'social_youtube', 'social_instagram'],
        ],
        'garage' => [
            'garage' => ['garage_name', 'garage_phone', 'garage_email', 'garage_whatsapp', 'garage_address', 'garage_hours'],
            'garage_map' => ['garage_place', 'garage_street_url'],
        ],
        'home' => [
            'home' => ['hero_title', 'hero_subtitle'],
        ],
    ];

    /** Blocs longs présentés en étapes : clé du titre (admin.steps) => champs. */
    private const STEPS = [
        'shop' => ['company' => ['company_name', 'address', 'opening_hours'], 'contact' => ['phone', 'phone_secondary', 'whatsapp', 'email']],
        'garage' => ['company' => ['garage_name', 'garage_address', 'garage_hours'], 'contact' => ['garage_phone', 'garage_whatsapp', 'garage_email']],
    ];

    public function edit(string $section = 'shop'): View
    {
        $values = Setting::all_values();

        if ($section !== 'home') {
            $values["{$section}_place"] = $this->currentPlace($section);
        }

        return view('admin.settings.section', [
            'section' => $section,
            'groups' => self::SECTIONS[$section],
            'steps' => self::STEPS,
            'values' => $values,
            'maps' => $section === 'home' ? null : GoogleMaps::forPlace($section),
            'englishValues' => Setting::query()->whereIn('key', Setting::TRANSLATABLE)->pluck('value_en', 'key')->all(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        // Chaque bloc de la page a son propre formulaire ; sans bloc précisé, toute la section est enregistrée.
        $keys = self::SECTIONS[$section][$request->string('group')->toString()] ?? array_merge(...array_values(self::SECTIONS[$section]));

        $validated = $request->validate($this->rules($keys), [], (array) __('admin.settings.labels'));

        if ($section !== 'home') {
            $validated = $this->readGoogleMapsFields($validated, $section);
        }

        $english = $validated['en'] ?? [];
        unset($validated['en']);

        foreach ($validated as $key => $value) {
            // Une valeur identique à celle du .env n'est pas copiée : le .env reste alors la référence.
            $attributes = ['value' => isset(Setting::ENV_CONFIG[$key]) && $value === Setting::fallback($key) ? null : $value];

            if (in_array($key, Setting::TRANSLATABLE, true)) {
                $attributes['value_en'] = $english[$key] ?? null;
            }

            Setting::updateOrCreate(['key' => $key], $attributes);
        }

        return back()->with('success', __('admin.settings.saved'));
    }

    /**
     * Transforme le lieu et le lien Street View saisis en réglages affichables.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function readGoogleMapsFields(array $validated, string $section): array
    {
        $placeKey = "{$section}_place";
        $streetKey = "{$section}_street_url";

        if (isset($validated[$placeKey]) && $validated[$placeKey] !== $this->currentPlace($section)) {
            $place = GoogleMaps::findPlace($validated[$placeKey])
                ?? throw ValidationException::withMessages([$placeKey => __('admin.settings.place_invalid')]);

            $validated["{$section}_lat"] = $place['lat'];
            $validated["{$section}_lng"] = $place['lng'];
            $validated["{$section}_map_query"] = $place['query'];
            $validated["{$section}_maps_url"] = $place['url'];
        } else {
            unset($validated[$placeKey]);
        }

        if (filled($validated[$streetKey] ?? null)) {
            $validated[$streetKey] = GoogleMaps::streetViewUrl($validated[$streetKey])
                ?? throw ValidationException::withMessages([$streetKey => __('admin.settings.street_invalid')]);
        }

        return $validated;
    }

    /** Ce qui s'affiche dans le champ « Lieu » : la dernière saisie, sinon le lien de la fiche. */
    private function currentPlace(string $section): string
    {
        return Setting::get("{$section}_place") ?: Setting::get("{$section}_maps_url");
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
        $rules['email'] = ['nullable', 'email'];
        $rules['garage_email'] = ['nullable', 'email'];
        $rules['company_name'] = ['required', 'string', 'max:100'];

        foreach (['shop', 'garage'] as $place) {
            $rules["{$place}_place"] = ['sometimes', 'required', 'string', 'max:2000'];
            $rules["{$place}_street_url"] = ['nullable', 'string', 'max:2000'];
        }

        $rules = array_intersect_key($rules, array_flip($keys));

        foreach (array_intersect(Setting::TRANSLATABLE, $keys) as $key) {
            $rules['en.'.$key] = ['nullable', 'string', 'max:300'];
        }

        return $rules;
    }
}
