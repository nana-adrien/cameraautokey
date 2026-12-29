<?php

namespace Tests\Unit;

use App\Support\EmailParser;
use Tests\TestCase;

class EmailParserTest extends TestCase
{
    public function test_reads_the_text_and_attachment_names_of_a_multipart_email(): void
    {
        $email = EmailParser::parse(implode("\r\n", [
            'From: =?UTF-8?Q?Andr=C3=A9_Ngu=C3=A9ma?= <andre@example.com>',
            'Subject: =?UTF-8?B?'.base64_encode('Clé perdue').'?=',
            'Message-ID: <abc@example.com>',
            'Date: Mon, 28 Dec 2026 10:15:00 +0100 (WAT)',
            'Content-Type: multipart/mixed;',
            ' boundary="ext"',
            '',
            '--ext',
            'Content-Type: multipart/alternative; boundary=int',
            '',
            '--int',
            'Content-Type: text/plain; charset=ISO-8859-1',
            'Content-Transfer-Encoding: quoted-printable',
            '',
            'J=E9sus, ma cl=E9 est cass=E9e.',
            '--int',
            'Content-Type: text/html; charset=UTF-8',
            '',
            '<p>version HTML</p>',
            '--int--',
            '--ext',
            'Content-Type: image/jpeg; name="photo.jpg"',
            'Content-Disposition: attachment; filename*=UTF-8\'\'cl%C3%A9.jpg',
            'Content-Transfer-Encoding: base64',
            '',
            'AAAA',
            '--ext--',
        ]));

        $this->assertSame('André Nguéma', $email['name']);
        $this->assertSame('andre@example.com', $email['email']);
        $this->assertSame('Clé perdue', $email['subject']);
        $this->assertSame('<abc@example.com>', $email['id']);
        $this->assertSame('2026-12-28T09:15:00+00:00', $email['date']->utc()->toIso8601String());
        $this->assertSame('Jésus, ma clé est cassée.', $email['text']);
        $this->assertSame(['clé.jpg'], $email['attachments']);
    }

    public function test_html_only_email_becomes_plain_text_without_scripts(): void
    {
        $email = EmailParser::parse("From: client@example.com\nContent-Type: text/html; charset=utf-8\n\n<style>p{}</style><p>Bonjour&nbsp;!</p><script>alert(1)</script><p>Prix&nbsp;?<br>Merci</p>");

        $this->assertSame('client@example.com', $email['name']);
        $this->assertSame("Bonjour !\nPrix ?\nMerci", $email['text']);
    }

    public function test_malformed_email_stays_readable(): void
    {
        $email = EmailParser::parse("Date: n'importe quoi\nContent-Type: text/plain; charset=inconnu\n\nCl\xE9 cass\xE9e");

        $this->assertNull($email['date']);
        $this->assertSame('Clé cassée', $email['text']);
        $this->assertSame('', EmailParser::parse('')['text']);
    }
}
