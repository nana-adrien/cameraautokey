<?php

namespace App\Models;

use App\Models\Concerns\HasReadStatus;
use App\Models\Concerns\HasTranslatedLabels;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasReadStatus, HasTranslatedLabels;

    public const TYPES = [
        'contact' => 'Contact',
        'intervenant' => 'Candidature intervenant',
        'professionnel' => 'Demande professionnelle',
        'newsletter' => 'Inscription newsletter',
        'garage' => 'Demande garage 3K',
    ];

    /** E-mail relevé dans une boîte (voir App\Services\MailboxSync) ; hors de TYPES, que le formulaire public accepte. */
    public const TYPE_EMAIL = 'email';

    protected $fillable = ['type', 'name', 'email', 'phone', 'company', 'subject', 'message', 'read_at', 'mailbox', 'external_id'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function typeLabel(): string
    {
        return $this->translatedLabel('common.orders.message_types.'.$this->type, (string) $this->type);
    }
}
