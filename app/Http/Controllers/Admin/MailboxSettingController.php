<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MailboxSync;
use App\Support\MailboxConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Accès aux boîtes e-mail dont les courriers arrivent dans les messages. */
class MailboxSettingController extends Controller
{
    public function edit(): View
    {
        $mailboxes = [];

        foreach (MailboxConfig::ADDRESS_KEYS as $mailbox => $addressKey) {
            $state = MailboxConfig::state($mailbox);
            $mailboxes[$mailbox] = [
                'address' => MailboxConfig::address($mailbox),
                'host' => MailboxConfig::storedHost($mailbox),
                'automatic_host' => MailboxConfig::automaticHost(MailboxConfig::address($mailbox)),
                'has_password' => MailboxConfig::password($mailbox) !== '',
                'has_stored_password' => MailboxConfig::hasStoredPassword($mailbox),
                'configured' => MailboxConfig::configured($mailbox),
                'checked_at' => isset($state['checked_at']) ? Carbon::createFromTimestamp($state['checked_at'], config('app.timezone')) : null,
                'error' => $state['error'] ?? null,
            ];
        }

        return view('admin.settings.mailboxes', ['mailboxes' => $mailboxes]);
    }

    public function update(Request $request, string $mailbox): RedirectResponse
    {
        $validated = $request->validate([
            'address' => ['nullable', 'email', 'max:200'],
            'password' => ['nullable', 'string', 'max:200', 'not_regex:/[\r\n\x00]/'],
            'host' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+(\.[a-z0-9-]+)+$/i'],
            'remove_password' => ['sometimes', 'boolean'],
        ], ['host.regex' => __('admin.mailboxes.host_invalid')]);

        $addressKey = MailboxConfig::ADDRESS_KEYS[$mailbox];
        $address = $validated['address'] ?? null;
        $host = $validated['host'] ?? null;

        // Une valeur identique à celle du .env n'est pas copiée : le .env reste alors la référence.
        Setting::updateOrCreate(['key' => $addressKey], ['value' => $address === Setting::fallback($addressKey) ? null : $address]);
        Setting::updateOrCreate(['key' => "mailbox_{$mailbox}_host"], ['value' => $host]);

        // Champ laissé vide : le mot de passe enregistré est conservé.
        if (filled($validated['password'] ?? null)) {
            $password = trim($validated['password']);
            // Google affiche ses mots de passe d'application par groupes de 4 lettres.
            MailboxConfig::savePassword($mailbox, preg_match('/^[a-z]{4}( [a-z]{4}){3}$/i', $password) ? str_replace(' ', '', $password) : $password);
        } elseif ($request->boolean('remove_password')) {
            MailboxConfig::savePassword($mailbox, null);
        }

        return $this->backToPage()->with('success', __('admin.mailboxes.saved'));
    }

    public function sync(MailboxSync $mailboxes): RedirectResponse
    {
        $result = $mailboxes->run();

        if ($result['busy']) {
            return $this->backToPage()->with('error', __('admin.mailboxes.busy'));
        }

        if ($result['checked'] === 0) {
            return $this->backToPage()->with('error', __('admin.mailboxes.incomplete'));
        }

        return $result['errors'] === []
            ? $this->backToPage()->with('success', trans_choice('admin.mailboxes.synced', $result['imported']))
            : $this->backToPage()->with('error', __('admin.mailboxes.sync_failed', ['errors' => implode(' ', array_map(
                fn (string $mailbox, string $error): string => __("admin.settings.sections.$mailbox").' : '.$error,
                array_keys($result['errors']), $result['errors'],
            ))]));
    }

    private function backToPage(): RedirectResponse
    {
        return redirect()->route('admin.settings.mailboxes.edit');
    }
}
