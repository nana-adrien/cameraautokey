<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Support\EmailParser;
use App\Support\MailboxConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

/** Copie dans les messages du dashboard les e-mails reçus par la boutique et le garage. */
class MailboxSync
{
    /** À la première relève, reprendre les e-mails des derniers jours. */
    private const FIRST_SYNC_DAYS = 7;

    /** Le reste est pris à la relève suivante. */
    private const MAX_PER_RUN = 50;

    /** Le texte précède les pièces jointes, inutile de tout télécharger. */
    private const MAX_BYTES = 2_000_000;

    /** Limite de la colonne « message » (TEXT) sur MySQL. */
    private const MAX_TEXT_BYTES = 60_000;

    private const STALE_AFTER_SECONDS = 120;

    public function __construct(private ImapClient $imap) {}

    /**
     * @return array{imported: int, errors: array<string, string>, checked: int, busy: bool}
     */
    public function run(): array
    {
        $result = ['imported' => 0, 'errors' => [], 'checked' => 0, 'busy' => false];
        $lock = Cache::lock('mailboxes:sync', 300);

        if (! $lock->get()) {
            return ['busy' => true] + $result;
        }

        try {
            $addresses = [];

            foreach (array_keys(MailboxConfig::ADDRESS_KEYS) as $mailbox) {
                $address = strtolower(MailboxConfig::address($mailbox));

                // Une même adresse pour les deux entreprises n'est relevée qu'une fois.
                if (! MailboxConfig::configured($mailbox) || in_array($address, $addresses, true)) {
                    continue;
                }

                $addresses[] = $address;
                $result['checked']++;
                $error = null;

                try {
                    $result['imported'] += $this->sync($mailbox, $address);
                } catch (Throwable $e) {
                    if (! $e instanceof \RuntimeException || $e instanceof \PDOException) {
                        report($e);
                        $error = __('admin.mailboxes.errors.unexpected');
                    } else {
                        $error = $e->getMessage();
                    }

                    $result['errors'][$mailbox] = $error;
                } finally {
                    $this->imap->close();
                }

                MailboxConfig::saveState($mailbox, ['checked_at' => now()->timestamp, 'error' => $error] + MailboxConfig::state($mailbox));
            }
        } finally {
            $lock->release();
        }

        return $result;
    }

    /** Relève après l'affichage de la page si la dernière date : le dashboard reste à jour même sans tâche planifiée. */
    public function refreshInBackground(): void
    {
        foreach (array_keys(MailboxConfig::ADDRESS_KEYS) as $mailbox) {
            if (MailboxConfig::configured($mailbox) && (MailboxConfig::state($mailbox)['checked_at'] ?? 0) < now()->timestamp - self::STALE_AFTER_SECONDS) {
                defer(fn () => $this->run(), 'mailboxes-sync');

                return;
            }
        }
    }

    private function sync(string $mailbox, string $address): int
    {
        $this->imap->connect(MailboxConfig::host($mailbox), MailboxConfig::port());
        $this->imap->login($address, MailboxConfig::password($mailbox));
        $uidValidity = $this->imap->openInbox();

        $state = MailboxConfig::state($mailbox);

        // Autre adresse ou boîte renumérotée par le serveur : les anciens repères ne valent plus rien.
        if (($state['address'] ?? null) !== $address || ($state['uid_validity'] ?? null) !== $uidValidity) {
            $state = ['address' => $address, 'uid_validity' => $uidValidity, 'last_uid' => 0];
        }

        $lastUid = $state['last_uid'];
        $uids = $this->imap->search($lastUid > 0
            ? 'UID '.($lastUid + 1).':*'
            : 'SINCE '.now()->subDays(self::FIRST_SYNC_DAYS)->format('j-M-Y'));

        // « n:* » renvoie toujours le dernier e-mail, même déjà relevé.
        $uids = array_slice(array_filter($uids, fn (int $uid): bool => $uid > $lastUid), 0, self::MAX_PER_RUN);
        $imported = 0;

        foreach ($uids as $uid) {
            $raw = $this->imap->fetch($uid, self::MAX_BYTES);

            if ($raw !== null && $this->store($mailbox, $address, $raw)) {
                $imported++;
            }

            // Repère avancé e-mail par e-mail : une coupure ne fait rien perdre ni recommencer.
            MailboxConfig::saveState($mailbox, $state = ['last_uid' => $uid] + $state);
        }

        MailboxConfig::saveState($mailbox, $state);

        return $imported;
    }

    private function store(string $mailbox, string $address, string $raw): bool
    {
        $email = EmailParser::parse($raw);
        $externalId = hash('sha256', $address.'|'.($email['id'] !== '' ? $email['id'] : $raw));

        if (ContactMessage::where('external_id', $externalId)->exists()) {
            return false;
        }

        $text = $email['text'] !== '' ? $email['text'] : __('admin.mailboxes.no_text');

        if ($email['attachments'] !== []) {
            $text = mb_strcut($text, 0, self::MAX_TEXT_BYTES - 5_000)."\n\n".__('admin.mailboxes.attachments', ['files' => implode(', ', $email['attachments'])]);
        }

        $message = new ContactMessage([
            'type' => ContactMessage::TYPE_EMAIL,
            'name' => Str::limit($email['name'] ?: '—', 200),
            'email' => Str::limit($email['email'], 250, ''),
            'subject' => Str::limit($email['subject'], 200) ?: null,
            'message' => mb_strcut($text, 0, self::MAX_TEXT_BYTES),
            'mailbox' => $mailbox,
            'external_id' => $externalId,
        ]);
        $message->created_at = $email['date']?->isPast() ? $email['date'] : now();

        return $message->save();
    }
}
