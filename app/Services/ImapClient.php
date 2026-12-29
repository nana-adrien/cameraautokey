<?php

namespace App\Services;

use RuntimeException;

/**
 * Lecture seule d'une boîte e-mail (IMAP sur TLS), sans l'extension PHP « imap »,
 * absente de PHP 8.4+. Rien n'est modifié ni marqué comme lu dans la boîte.
 */
class ImapClient
{
    private const TIMEOUT = 10;

    /** @var resource|null */
    private $stream = null;

    private int $tag = 0;

    private string $host = '';

    public function connect(string $host, int $port): void
    {
        $stream = @stream_socket_client("ssl://$host:$port", $code, $error, self::TIMEOUT);

        if ($stream === false) {
            throw new RuntimeException(__('admin.mailboxes.errors.connection', ['host' => $host]));
        }

        $this->host = $host;
        $this->useStream($stream);
    }

    /** @param resource $stream */
    public function useStream($stream): void
    {
        $this->stream = $stream;
        $this->tag = 0;
        stream_set_timeout($stream, self::TIMEOUT);
        $this->readLine(); // message d'accueil du serveur
    }

    public function login(string $address, #[\SensitiveParameter] string $password): void
    {
        try {
            $this->command('LOGIN '.$this->quote($address).' '.$this->quote($password));
        } catch (ImapRefusedException) {
            $error = $this->host === 'imap.gmail.com' ? 'login_gmail' : 'login';

            throw new RuntimeException(__("admin.mailboxes.errors.$error", ['host' => $this->host]));
        }
    }

    /** Ouvre la boîte de réception en lecture seule et renvoie son UIDVALIDITY. */
    public function openInbox(): int
    {
        foreach ($this->command('EXAMINE INBOX') as $line) {
            if (preg_match('/UIDVALIDITY (\d+)/i', $line['text'], $match)) {
                return (int) $match[1];
            }
        }

        return 0;
    }

    /**
     * @param  string  $criteria  Critère IMAP, par exemple « UID 12:* » ou « SINCE 1-Jan-2026 »
     * @return array<int, int> UID par ordre d'arrivée
     */
    public function search(string $criteria): array
    {
        $uids = [];

        foreach ($this->command('UID SEARCH '.$criteria) as $line) {
            if (preg_match('/^\* SEARCH\b(.*)$/i', $line['text'], $match)) {
                $uids = array_merge($uids, array_map('intval', preg_split('/\s+/', trim($match[1]), -1, PREG_SPLIT_NO_EMPTY)));
            }
        }

        sort($uids);

        return array_values(array_unique($uids));
    }

    /** Les $maxBytes premiers octets de l'e-mail brut, ou null s'il a disparu entre-temps. */
    public function fetch(int $uid, int $maxBytes): ?string
    {
        foreach ($this->command("UID FETCH $uid (BODY.PEEK[]<0.$maxBytes>)") as $line) {
            if ($line['literal'] !== null) {
                return $line['literal'];
            }
        }

        return null;
    }

    public function close(): void
    {
        if ($this->stream !== null) {
            @fwrite($this->stream, "Z LOGOUT\r\n");
            fclose($this->stream);
            $this->stream = null;
        }
    }

    /** @return array<int, array{text: string, literal: ?string}> */
    private function command(#[\SensitiveParameter] string $command): array
    {
        $tag = 'A'.++$this->tag;
        $request = "$tag $command\r\n";

        if (@fwrite($this->stream, $request) !== strlen($request)) {
            throw new RuntimeException(__('admin.mailboxes.errors.interrupted'));
        }

        for ($lines = []; ;) {
            $line = $this->readResponse();

            if (! str_starts_with($line['text'], $tag.' ')) {
                $lines[] = $line;

                continue;
            }

            if (! preg_match('/^\S+ OK\b/i', $line['text'])) {
                throw new ImapRefusedException(__('admin.mailboxes.errors.refused', ['error' => mb_scrub(substr($line['text'], strlen($tag) + 1, 200))]));
            }

            return $lines;
        }
    }

    /**
     * Une réponse complète : une ligne terminée par « {n} » est suivie de n octets bruts.
     *
     * @return array{text: string, literal: ?string}
     */
    private function readResponse(): array
    {
        $text = $this->readLine();
        $literal = null;

        while (preg_match('/\{(\d+)\}$/', $text, $match)) {
            $literal = $this->readBytes((int) $match[1]);
            $text = substr($text, 0, -strlen($match[0])).$this->readLine();
        }

        return ['text' => $text, 'literal' => $literal];
    }

    private function readLine(): string
    {
        $line = fgets($this->stream);

        if ($line === false) {
            throw new RuntimeException(__('admin.mailboxes.errors.interrupted'));
        }

        return rtrim($line, "\r\n");
    }

    private function readBytes(int $length): string
    {
        $bytes = '';

        while (strlen($bytes) < $length) {
            $chunk = fread($this->stream, min(65536, $length - strlen($bytes)));

            if ($chunk === false || $chunk === '') {
                throw new RuntimeException(__('admin.mailboxes.errors.interrupted'));
            }

            $bytes .= $chunk;
        }

        return $bytes;
    }

    private function quote(#[\SensitiveParameter] string $value): string
    {
        if (preg_match('/[\r\n\0]/', $value)) {
            throw new RuntimeException(__('admin.mailboxes.errors.login', ['host' => $this->host]));
        }

        return '"'.addcslashes($value, '"\\').'"';
    }
}
