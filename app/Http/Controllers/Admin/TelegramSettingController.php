<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\TelegramNotifier;
use App\Support\TelegramConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Connexion des notifications à un groupe ou un canal Telegram. */
class TelegramSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.telegram', [
            'telegram' => [
                'enabled' => TelegramConfig::enabled(),
                'chat_id' => TelegramConfig::chatId(),
                'has_token' => TelegramConfig::token() !== '',
                'has_stored_token' => TelegramConfig::hasStoredToken(),
                'configured' => TelegramConfig::configured(),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (is_string($request->input('telegram_chat_id'))) {
            // Un lien public t.me/moncanal devient @moncanal.
            $request->merge(['telegram_chat_id' => preg_replace('#^(?:https?://)?t\.me/(\w+)/?$#i', '@$1', trim($request->input('telegram_chat_id')))]);
        }

        $validated = $request->validate([
            'telegram_enabled' => ['sometimes', 'in:0,1'],
            'telegram_bot_token' => ['nullable', 'string', 'max:200', 'regex:/^\d+:[A-Za-z0-9_-]{20,}$/'],
            'telegram_chat_id' => ['nullable', 'string', 'max:100', 'regex:/^(-?\d+|@[A-Za-z]\w{3,})$/'],
            'remove_token' => ['sometimes', 'boolean'],
        ], [
            'telegram_bot_token.regex' => __('admin.telegram.token_invalid'),
            'telegram_chat_id.regex' => __('admin.telegram.chat_invalid'),
        ]);

        foreach (['telegram_enabled', 'telegram_chat_id'] as $key) {
            if (array_key_exists($key, $validated)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $validated[$key]]);
            }
        }

        // Champ laissé vide : le jeton enregistré est conservé.
        if (filled($validated['telegram_bot_token'] ?? null)) {
            TelegramConfig::saveToken($validated['telegram_bot_token']);
        } elseif ($request->boolean('remove_token')) {
            TelegramConfig::saveToken(null);
        }

        return $this->backToPage()->with('success', __('admin.telegram.saved'));
    }

    public function test(TelegramNotifier $telegram): RedirectResponse
    {
        if (! TelegramConfig::configured()) {
            return $this->backToPage()->with('error', __('admin.telegram.incomplete'));
        }

        try {
            $telegram->sendTest();
        } catch (\RuntimeException $e) {
            return $this->backToPage()->with('error', __('admin.telegram.test_failed', ['error' => $e->getMessage()]));
        }

        return $this->backToPage()->with('success', __('admin.telegram.test_sent'));
    }

    public function detect(TelegramNotifier $telegram): RedirectResponse
    {
        if (TelegramConfig::token() === '') {
            return $this->backToPage()->with('error', __('admin.telegram.token_first'));
        }

        try {
            $chats = $telegram->recentChats();
        } catch (\RuntimeException $e) {
            return $this->backToPage()->with('error', __('admin.telegram.detect_failed', ['error' => $e->getMessage()]));
        }

        return $chats === []
            ? $this->backToPage()->with('error', __('admin.telegram.detect_empty'))
            : $this->backToPage()->with('telegram_chats', $chats);
    }

    private function backToPage(): RedirectResponse
    {
        return redirect()->route('admin.settings.telegram.edit');
    }
}
