<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const LABELS = [
        'company_name' => 'Nom de l’entreprise',
        'phone' => 'Téléphone principal',
        'phone_secondary' => 'Téléphone secondaire (Yaoundé ou autre agence)',
        'email' => 'E-mail de contact',
        'whatsapp' => 'Numéro WhatsApp (format international, sans +)',
        'address' => 'Adresse de la boutique Camer Auto Key',
        'garage_name' => 'Nom du garage',
        'garage_phone' => 'Téléphone du garage',
        'garage_whatsapp' => 'WhatsApp du garage (format international, sans +)',
        'shop_lat' => 'Boutique Camer Auto Key — latitude GPS (ex. 4.0614)',
        'shop_lng' => 'Boutique Camer Auto Key — longitude GPS (ex. 9.7347)',
        'shop_maps_url' => 'Boutique Camer Auto Key — lien de la fiche Google Maps',
        'garage_address' => 'Adresse du garage',
        'garage_hours' => 'Horaires du garage',
        'garage_lat' => 'Garage — latitude GPS',
        'garage_lng' => 'Garage — longitude GPS',
        'garage_maps_url' => 'Garage — lien de la fiche Google Maps',
        'opening_hours' => 'Horaires d’ouverture de l’atelier',
        'social_facebook' => 'Lien Facebook',
        'social_tiktok' => 'Lien TikTok',
        'social_youtube' => 'Lien YouTube',
        'social_instagram' => 'Lien Instagram',
        'hero_title' => 'Titre de la page d’accueil',
        'hero_subtitle' => 'Sous-titre de la page d’accueil',
    ];

    public function edit(): View
    {
        return view('admin.settings', [
            'values' => Setting::all_values(),
            'englishValues' => Setting::query()->whereIn('key', Setting::TRANSLATABLE)->pluck('value_en', 'key')->all(),
            'labels' => collect(self::LABELS)->map(fn (string $label, string $key): string => Lang::hasForLocale("admin.settings.labels.$key") ? __("admin.settings.labels.$key") : $label)->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = array_fill_keys(array_keys(self::LABELS), ['nullable', 'string', 'max:300']);
        $rules['email'] = ['required', 'email'];
        $rules['company_name'] = ['required', 'string', 'max:100'];
        foreach (['shop_lat', 'garage_lat'] as $key) {
            $rules[$key] = ['nullable', 'numeric', 'between:-90,90'];
        }
        foreach (['shop_lng', 'garage_lng'] as $key) {
            $rules[$key] = ['nullable', 'numeric', 'between:-180,180'];
        }
        $rules['garage_maps_url'] = ['nullable', 'url', 'max:300'];
        $rules['shop_maps_url'] = ['nullable', 'url', 'max:300'];

        foreach (Setting::TRANSLATABLE as $key) {
            $rules['en.'.$key] = ['nullable', 'string', 'max:300'];
        }

        $validated = $request->validate($rules);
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
}
