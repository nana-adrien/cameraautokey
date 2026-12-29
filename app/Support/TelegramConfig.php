<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Connexion Telegram : les valeurs saisies dans l'administration priment, sinon
 * TELEGRAM_BOT_TOKEN / TELEGRAM_CHAT_ID. Le jeton est chiffré en base et n'est
 * jamais mêlé aux réglages transmis aux pages du site.
 */
class TelegramConfig
{
    public static function token(): string
    {
        return self::storedToken() ?: (string) config('services.telegram.bot_token');
    }

    public static function chatId(): string
    {
        return Setting::private('telegram_chat_id') ?: (string) config('services.telegram.chat_id');
    }

    public static function enabled(): bool
    {
        return Setting::private('telegram_enabled') !== '0';
    }

    public static function configured(): bool
    {
        return self::token() !== '' && self::chatId() !== '';
    }

    public static function hasStoredToken(): bool
    {
        return self::storedToken() !== '';
    }

    public static function saveToken(#[\SensitiveParameter] ?string $token): void
    {
        Setting::updateOrCreate(['key' => 'telegram_bot_token'], ['value' => filled($token) ? Crypt::encryptString($token) : null]);
    }

    private static function storedToken(): string
    {
        $encrypted = Setting::private('telegram_bot_token');

        try {
            return $encrypted === '' ? '' : Crypt::decryptString($encrypted);
        } catch (DecryptException) {
            // APP_KEY a changé : le jeton est à ressaisir.
            return '';
        }
    }
}
