<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Throwable;

/** Extrait d'un e-mail brut (MIME) ce que le dashboard affiche. Ne lève jamais d'exception : un e-mail mal formé reste lisible. */
class EmailParser
{
    private const MAX_DEPTH = 8;

    /**
     * @return array{id: string, name: string, email: string, subject: string, date: ?Carbon, text: string, attachments: array<int, string>}
     */
    public static function parse(string $raw): array
    {
        [$headers, $body] = self::split($raw);
        $parts = ['plain' => [], 'html' => [], 'attachments' => []];
        self::collect($headers, $body, $parts);

        $text = trim(implode("\n\n", $parts['plain']));
        [$name, $email] = self::sender($headers['from'] ?? '');

        return [
            'id' => trim($headers['message-id'] ?? ''),
            'name' => $name !== '' ? $name : $email,
            'email' => $email,
            'subject' => self::decodeHeader($headers['subject'] ?? ''),
            'date' => self::date($headers['date'] ?? ''),
            'text' => $text !== '' ? $text : self::htmlToText(implode("\n", $parts['html'])),
            'attachments' => $parts['attachments'],
        ];
    }

    /** @return array{0: array<string, string>, 1: string} */
    private static function split(string $raw): array
    {
        $pieces = preg_split('/\r?\n\r?\n/', ltrim($raw, "\r\n"), 2);
        $headers = [];

        // Une ligne qui commence par un espace prolonge l'en-tête précédent.
        foreach (preg_split('/\r?\n/', (string) preg_replace('/\r?\n[ \t]+/', ' ', $pieces[0])) as $line) {
            [$name, $value] = array_pad(explode(':', $line, 2), 2, '');
            $headers[strtolower(trim($name))] ??= trim($value);
        }

        return [$headers, $pieces[1] ?? ''];
    }

    /**
     * @param  array<string, string>  $headers
     * @param  array{plain: array<int, string>, html: array<int, string>, attachments: array<int, string>}  $parts
     */
    private static function collect(array $headers, string $body, array &$parts, int $depth = 0): void
    {
        $contentType = $headers['content-type'] ?? 'text/plain';
        $type = strtolower(trim(explode(';', $contentType)[0]));
        $disposition = $headers['content-disposition'] ?? '';

        if (str_starts_with($type, 'multipart/') && $depth < self::MAX_DEPTH) {
            $boundary = self::parameter($contentType, 'boundary');

            if ($boundary !== '') {
                $sections = preg_split('/^--'.preg_quote($boundary, '/').'(?:--)?[ \t]*\r?$/m', $body) ?: [];

                foreach (array_slice($sections, 1) as $section) {
                    if (trim($section) !== '') {
                        self::collect(...self::split($section), parts: $parts, depth: $depth + 1);
                    }
                }

                return;
            }
        }

        $filename = self::parameter($disposition, 'filename') ?: self::parameter($contentType, 'name');

        if ($filename !== '' || str_starts_with(strtolower($disposition), 'attachment')) {
            $parts['attachments'][] = $filename !== '' ? $filename : $type;

            return;
        }

        if (in_array($type, ['text/plain', 'text/html'], true)) {
            $decoded = match (strtolower(trim($headers['content-transfer-encoding'] ?? ''))) {
                'base64' => (string) base64_decode($body),
                'quoted-printable' => quoted_printable_decode($body),
                default => $body,
            };
            $parts[$type === 'text/plain' ? 'plain' : 'html'][] = self::toUtf8($decoded, self::parameter($contentType, 'charset'));
        }
    }

    /** Paramètre d'en-tête : name="x", name=x ou la forme encodée name*=UTF-8''x. */
    private static function parameter(string $header, string $name): string
    {
        if (preg_match('/;\s*'.$name.'\*(?:0\*)?=([\w-]*)\'[^\']*\'([^;\s]+)/i', $header, $match)) {
            return self::toUtf8(rawurldecode($match[2]), $match[1]);
        }

        if (preg_match('/;\s*'.$name.'\s*=\s*(?:"([^"]*)"|([^;\s]+))/i', $header, $match)) {
            return self::decodeHeader($match[2] ?? $match[1]);
        }

        return '';
    }

    /** @return array{0: string, 1: string} */
    private static function sender(string $from): array
    {
        if (preg_match('/^(.*)<([^<>]*)>/s', $from, $match)) {
            return [trim(self::decodeHeader(trim($match[1], " \t\"")), " \t\""), trim($match[2])];
        }

        return ['', trim(self::decodeHeader($from))];
    }

    private static function decodeHeader(string $value): string
    {
        $decoded = str_contains($value, '=?')
            ? @iconv_mime_decode($value, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8')
            : $value;

        return trim(self::toUtf8($decoded === false ? $value : $decoded, ''));
    }

    private static function toUtf8(string $text, string $charset): string
    {
        if ($charset !== '' && strcasecmp($charset, 'utf-8') !== 0) {
            $converted = @iconv($charset, 'UTF-8//IGNORE', $text);

            if ($converted !== false) {
                return $converted;
            }
        }

        // Sans jeu de caractères fiable : les vieux logiciels écrivent en Windows-1252.
        return mb_check_encoding($text, 'UTF-8') ? $text : mb_scrub((string) mb_convert_encoding($text, 'UTF-8', 'Windows-1252'));
    }

    private static function htmlToText(string $html): string
    {
        $html = (string) preg_replace('#<(style|script|head|title)\b[^>]*>.*?</\1\s*>#is', '', $html);
        $html = (string) preg_replace('/\s+/u', ' ', $html);
        $html = (string) preg_replace('#<br\s*/?>|</(p|div|tr|li|h[1-6]|table)\s*>#i', "\n", $html);
        $text = str_replace("\u{A0}", ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return trim((string) preg_replace(['/[ \t]*\n[ \t]*/', '/\n{3,}/'], ["\n", "\n\n"], $text));
    }

    private static function date(string $date): ?Carbon
    {
        try {
            // « (UTC) » en fin de date est un commentaire.
            return $date === '' ? null : Carbon::parse(trim((string) preg_replace('/\([^)]*\)/', '', $date)))->setTimezone(config('app.timezone'));
        } catch (Throwable) {
            return null;
        }
    }
}
