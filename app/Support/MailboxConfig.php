<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * Boîtes e-mail relevées pour le dashboard. Les valeurs saisies dans l'administration
 * priment, sinon SHOP_EMAIL / GARAGE_EMAIL et leurs mots de passe. Les mots de passe
 * sont chiffrés en base et jamais transmis aux pages du site.
 */
class MailboxConfig
{
    /** Boîte => réglage qui contient son adresse. */
    public const ADDRESS_KEYS = ['shop' => 'email', 'garage' => 'garage_email'];

    public static function address(string $mailbox): string
    {
        return Setting::get(self::ADDRESS_KEYS[$mailbox]);
    }

    public static function password(string $mailbox): string
    {
        return self::storedPassword($mailbox) ?: (string) config("services.mailboxes.$mailbox.password");
    }

    public static function host(string $mailbox): string
    {
        return self::storedHost($mailbox) ?: self::automaticHost(self::address($mailbox));
    }

    public static function storedHost(string $mailbox): string
    {
        return Setting::private("mailbox_{$mailbox}_host");
    }

    /** Serveur connu pour le domaine de l'adresse, sinon IMAP_HOST. */
    public static function automaticHost(string $address): string
    {
        $domain = strtolower(ltrim((string) strrchr($address, '@'), '@'));

        return (string) (config('services.mailboxes.hosts')[$domain] ?? config('services.mailboxes.host'));
    }

    public static function port(): int
    {
        return (int) config('services.mailboxes.port');
    }

    public static function configured(string $mailbox): bool
    {
        return self::address($mailbox) !== '' && self::password($mailbox) !== '';
    }

    public static function hasStoredPassword(string $mailbox): bool
    {
        return self::storedPassword($mailbox) !== '';
    }

    public static function savePassword(string $mailbox, #[\SensitiveParameter] ?string $password): void
    {
        Setting::updateOrCreate(['key' => "mailbox_{$mailbox}_password"], ['value' => filled($password) ? Crypt::encryptString($password) : null]);
    }

    /**
     * Avancement et résultat de la dernière relève.
     *
     * @return array{address?: string, uid_validity?: int, last_uid?: int, checked_at?: int, error?: ?string}
     */
    public static function state(string $mailbox): array
    {
        return json_decode(Setting::private("mailbox_{$mailbox}_state"), true) ?: [];
    }

    /** @param array<string, mixed> $state */
    public static function saveState(string $mailbox, array $state): void
    {
        // Sans évènement Eloquent : la relève ne doit pas vider le cache des réglages du site.
        DB::table('settings')->updateOrInsert(['key' => "mailbox_{$mailbox}_state"], ['value' => json_encode($state, JSON_INVALID_UTF8_SUBSTITUTE)]);
    }

    private static function storedPassword(string $mailbox): string
    {
        $encrypted = Setting::private("mailbox_{$mailbox}_password");

        try {
            return $encrypted === '' ? '' : Crypt::decryptString($encrypted);
        } catch (DecryptException) {
            // APP_KEY a changé : le mot de passe est à ressaisir.
            return '';
        }
    }
}
