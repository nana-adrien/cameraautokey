<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\Order;
use App\Models\Setting;
use App\Support\Money;
use App\Support\TelegramConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TelegramNotifier
{
    public function sendOrder(Order $order): void
    {
        $this->notify(
            $order,
            'admin.orders.show',
            fn (): string => $this->orderCaption($order),
            function () use ($order): array {
                $pdf = app(OrderPdf::class);

                return [$pdf->render($order), $pdf->filename($order)];
            },
            'Telegram: envoi de la demande échoué',
            ['reference' => $order->reference],
        );
    }

    public function sendContactMessage(ContactMessage $message): void
    {
        if ($message->type === 'newsletter') {
            return;
        }

        $this->notify(
            $message,
            'admin.messages.show',
            fn (): string => $this->messageCaption($message),
            function () use ($message): array {
                $pdf = app(ContactMessagePdf::class);

                return [$pdf->render($message), $pdf->filename($message)];
            },
            'Telegram: envoi du message échoué',
            ['message_id' => $message->id],
        );
    }

    public function sendAppointment(Appointment $appointment): void
    {
        if (! $this->active()) {
            return;
        }

        $this->later(fn () => $this->sendText($this->appointmentCaption($appointment), 'admin.appointments.show', $appointment));
    }

    public function sendJobApplication(JobApplication $application): void
    {
        $this->notify(
            $application,
            'admin.applications.show',
            fn (): string => $this->applicationCaption($application),
            fn (): array => [Storage::get($application->cv_path), $application->cv_original_name],
            'Telegram: envoi de la candidature échoué',
            ['application_id' => $application->id],
        );
    }

    /**
     * Envoie la notification avec son document joint ; si le document ne peut pas
     * être produit ou envoyé, l'erreur est journalisée et la légende part seule.
     *
     * @param  callable(): string  $caption
     * @param  callable(): array{0: string, 1: string}  $document  contenu et nom du fichier
     * @param  array<string, mixed>  $logContext
     */
    private function notify(Model $model, string $route, callable $caption, callable $document, string $failure, array $logContext): void
    {
        if (! $this->active()) {
            return;
        }

        $this->later(function () use ($model, $route, $caption, $document, $failure, $logContext): void {
            $text = $caption();

            try {
                [$content, $filename] = $document();
                $this->sendDocument($content, $filename, $text, $route, $model);
            } catch (\Throwable $e) {
                Log::warning($failure, $logContext + ['error' => $this->redact($e->getMessage())]);

                $this->sendText($text, $route, $model);
            }
        });
    }

    /**
     * Message d'essai envoyé depuis les paramètres.
     *
     * @throws \RuntimeException avec l'explication de Telegram, sans le jeton
     */
    public function sendTest(): void
    {
        $this->call('sendMessage', [
            'chat_id' => $this->chatId(),
            'text' => '✅ '.__('admin.telegram.test_message', ['company' => Setting::get('company_name')]),
        ]);
    }

    /**
     * Groupes, canaux et conversations où le bot a été vu récemment.
     *
     * @return array<int, array{id: string, title: string, type: string}>
     *
     * @throws \RuntimeException avec l'explication de Telegram, sans le jeton
     */
    public function recentChats(): array
    {
        return collect($this->call('getUpdates', ['limit' => 100])['result'] ?? [])
            ->map(fn (array $update) => $update['my_chat_member']['chat'] ?? $update['channel_post']['chat'] ?? $update['message']['chat'] ?? null)
            ->filter()
            ->unique('id')
            ->map(fn (array $chat): array => [
                'id' => (string) $chat['id'],
                'title' => $chat['title'] ?? trim(($chat['first_name'] ?? '').' '.($chat['last_name'] ?? '')),
                'type' => $chat['type'],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function call(string $method, array $payload): array
    {
        try {
            $response = Http::timeout(15)->post($this->url($method), $payload);
        } catch (ConnectionException $e) {
            throw new \RuntimeException($this->redact($e->getMessage()));
        }

        if ($response->failed()) {
            throw new \RuntimeException((string) ($response->json('description') ?? 'HTTP '.$response->status()));
        }

        return (array) $response->json();
    }

    /**
     * Envoie après la réponse au visiteur : l'API Telegram peut mettre plusieurs
     * secondes à répondre, le visiteur ne doit pas attendre. TELEGRAM_DEFER=false
     * repasse en envoi immédiat si l'hébergeur coupe le travail après la réponse.
     */
    private function later(callable $send): void
    {
        if (config('services.telegram.defer') && ! app()->runningInConsole()) {
            defer($send);

            return;
        }

        $send();
    }

    private function sendDocument(string $content, string $filename, string $caption, string $route, Model $model): void
    {
        $response = Http::timeout(30)
            ->attach('document', $content, $filename)
            ->post($this->url('sendDocument'), $this->withKeyboard([
                'chat_id' => $this->chatId(),
                'caption' => Str::limit($caption, 1000, '…'),
                'parse_mode' => 'HTML',
            ], $route, $model));

        if ($response->failed()) {
            throw new \RuntimeException($response->body());
        }
    }

    private function sendText(string $text, string $route, Model $model): void
    {
        try {
            $response = Http::timeout(15)->post($this->url('sendMessage'), $this->withKeyboard([
                'chat_id' => $this->chatId(),
                'text' => Str::limit($text, 3900, '…'),
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ], $route, $model));

            if ($response->failed()) {
                throw new \RuntimeException($response->body());
            }
        } catch (\Throwable $e) {
            Log::warning('Telegram: notification texte échouée', ['error' => $this->redact($e->getMessage())]);
        }
    }

    private function orderCaption(Order $order): string
    {
        return implode("\n", [
            '🔑 <b>Nouvelle demande</b> <code>'.$this->escape($order->reference).'</code>',
            '🚗 '.$this->escape($order->brand_model).' ('.$order->year.') — '.$this->escape($order->plate),
            '🛠 '.$this->escape($order->label('need')).' · '.$this->escape($order->label('key_type')).' × '.$order->quantity,
            '📍 '.$this->escape($order->address).', '.$this->escape($order->district).', '.$this->escape($order->city),
            '👤 '.$this->escape($order->customer_name).' — '.$this->escape($order->customer_phone),
            '💰 '.$this->escape(Money::fcfa($order->estimated_price)).($order->emergency ? ' · ⚡ Express' : ''),
        ]);
    }

    private function messageCaption(ContactMessage $message): string
    {
        $lines = [
            '✉️ <b>Nouveau message</b> — '.$this->escape($message->typeLabel()),
            '👤 '.$this->escape($message->name).' — '.$this->escape($message->email),
        ];

        if ($message->phone) {
            $lines[] = '📞 '.$this->escape($message->phone);
        }

        if ($message->company) {
            $lines[] = '🏢 '.$this->escape($message->company);
        }

        if ($message->subject) {
            $lines[] = '📝 '.$this->escape($message->subject);
        }

        $lines[] = '';
        $lines[] = $this->escape(Str::limit($message->message, 600, '…'));

        return implode("\n", $lines);
    }

    private function appointmentCaption(Appointment $appointment): string
    {
        return implode("\n", array_filter([
            '📅 <b>Nouveau rendez-vous garage</b>',
            '👤 '.$this->escape($appointment->name).' — '.$this->escape($appointment->phone),
            $appointment->email ? '✉️ '.$this->escape($appointment->email) : null,
            '🚗 '.$this->escape($appointment->vehicleLabel()),
            $appointment->service ? '🔧 '.$this->escape($appointment->serviceLabel()) : null,
            $appointment->slotLabel() ? '🕗 '.$this->escape($appointment->slotLabel()) : null,
            $appointment->message ? "\n".$this->escape(Str::limit($appointment->message, 600, '…')) : null,
        ]));
    }

    private function applicationCaption(JobApplication $application): string
    {
        $offer = $application->jobOffer;

        $lines = [
            '💼 <b>Nouvelle candidature</b> — '.$this->escape($offer->title),
            '🏢 '.$this->escape($offer->companyLabel()).' · '.$this->escape($offer->location),
            '👤 '.$this->escape($application->name).' — '.$this->escape($application->phone),
            '✉️ '.$this->escape($application->email),
        ];

        if ($application->message) {
            $lines[] = '';
            $lines[] = $this->escape(Str::limit($application->message, 500, '…'));
        }

        return implode("\n", $lines);
    }

    /**
     * Ajoute le bouton « Ouvrir dans l'admin ». Telegram refuse les adresses locales
     * (localhost, IP) : le message part alors sans bouton plutôt que d'être rejeté.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function withKeyboard(array $payload, string $route, Model $model): array
    {
        $url = route($route, $model);
        $host = (string) parse_url($url, PHP_URL_HOST);

        if ($host === 'localhost' || ! str_contains($host, '.') || filter_var($host, FILTER_VALIDATE_IP)) {
            return $payload;
        }

        return $payload + [
            'reply_markup' => json_encode([
                'inline_keyboard' => [[
                    ['text' => 'Ouvrir dans l’admin', 'url' => $url],
                ]],
            ], JSON_UNESCAPED_UNICODE),
        ];
    }

    /**
     * Retire le token du bot des messages d'erreur avant de les journaliser.
     */
    private function redact(string $message): string
    {
        return $this->token() === '' ? $message : str_replace($this->token(), '[TOKEN]', $message);
    }

    private function url(string $method): string
    {
        return 'https://api.telegram.org/bot'.$this->token().'/'.$method;
    }

    private function active(): bool
    {
        return TelegramConfig::enabled() && TelegramConfig::configured() && ! DemoFeatures::isLocked('telegram');
    }

    private function token(): string
    {
        return TelegramConfig::token();
    }

    private function chatId(): string
    {
        return TelegramConfig::chatId();
    }

    private function escape(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
