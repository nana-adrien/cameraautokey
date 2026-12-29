<?php

namespace App\Notifications;

use App\Models\Setting;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * E-mail contenant un lien de compte. Envoyé immédiatement (sans file d'attente) :
 * l'administrateur doit savoir tout de suite si l'envoi a échoué.
 */
class AccountLinkNotification extends Notification
{
    /** @param  'invitation'|'email_change'|'password_reset'  $type */
    public function __construct(public string $type, public string $url, public int $hours) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $company = Setting::get('company_name');

        return (new MailMessage)
            ->subject(__("admin.mail.{$this->type}.subject", ['company' => $company]))
            ->greeting(__('admin.mail.greeting'))
            ->line(__("admin.mail.{$this->type}.intro", ['company' => $company]))
            ->action(__("admin.mail.{$this->type}.action"), $this->url)
            ->line(trans_choice('admin.mail.expires', $this->hours, ['hours' => $this->hours]))
            ->line(__('admin.mail.ignore'))
            ->salutation($company);
    }
}
