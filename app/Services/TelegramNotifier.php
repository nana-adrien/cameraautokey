<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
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

    public function isConfigured(): bool
    {
        return $this->token() !== '' && $this->chatId() !== '';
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
        if (! $this->isConfigured() || DemoFeatures::isLocked('telegram')) {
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

    private function token(): string
    {
        return (string) config('services.telegram.bot_token');
    }

    private function chatId(): string
    {
        return (string) config('services.telegram.chat_id');
    }

    private function escape(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
