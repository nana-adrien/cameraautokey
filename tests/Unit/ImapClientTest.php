<?php

namespace Tests\Unit;

use App\Services\ImapClient;
use RuntimeException;
use Tests\TestCase;

class ImapClientTest extends TestCase
{
    public function test_reads_an_inbox_without_modifying_it(): void
    {
        $raw = "Subject: Test\r\n\r\nUne ligne qui finit par {5}\r\nA5 OK piege";
        [$client, $server] = $this->clientReceiving([
            '* OK pret',
            'A1 OK connecte',
            '* 3 EXISTS', '* OK [UIDVALIDITY 42] ok', 'A2 OK [READ-ONLY] ok',
            '* SEARCH 12 7', 'A3 OK ok',
            '* 1 FETCH (UID 7 BODY[]<0> {'.strlen($raw).'}', $raw.')', 'A4 OK ok',
        ]);

        $client->login('a@example.com', 'mot"de\\passe');
        $this->assertSame(42, $client->openInbox());
        $this->assertSame([7, 12], $client->search('SINCE 1-Jan-2026'));
        $this->assertSame($raw, $client->fetch(7, 1000));
        $client->close();

        $sent = stream_get_contents($server);
        $this->assertStringContainsString('A1 LOGIN "a@example.com" "mot\\"de\\\\passe"', $sent);
        $this->assertStringContainsString('EXAMINE INBOX', $sent);
        $this->assertStringContainsString('BODY.PEEK[]<0.1000>', $sent);
    }

    public function test_refused_password_gives_a_clear_message(): void
    {
        [$client, $server] = $this->clientReceiving(['* OK pret', 'A1 NO [AUTHENTICATIONFAILED] Invalid credentials']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('mot de passe d’application refusé');

        $client->login('a@example.com', 'faux');
    }

    public function test_cut_connection_is_reported(): void
    {
        [$client, $server] = $this->clientReceiving(['* OK pret', '* 1 FETCH (BODY[]<0> {500}', 'debut']);
        stream_socket_shutdown($server, STREAM_SHUT_WR);

        $this->expectExceptionMessage('a coupé la connexion');

        $client->fetch(1, 1000);
    }

    /**
     * @param  array<int, string>  $lines
     * @return array{0: ImapClient, 1: resource}
     */
    private function clientReceiving(array $lines): array
    {
        [$local, $server] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
        fwrite($server, implode("\r\n", $lines)."\r\n");
        $client = new ImapClient;
        $client->useStream($local);

        return [$client, $server];
    }
}
