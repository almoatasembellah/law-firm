<?php
declare(strict_types=1);

/** Thin wrapper around PHP mail() with safe, UTF-8 headers. */
final class Mailer
{
    public static function send(string $to, string $subject, string $body, ?string $replyTo = null, ?string $replyName = null): bool
    {
        $from = (string)config('mail_from');
        $enc = fn(string $s) => mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n");

        $headers = [
            'From: ' . $enc((string)config('mail_from_name')) . " <$from>",
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . ($replyName ? $enc(self::oneLine($replyName)) . ' ' : '') . "<$replyTo>";
        }

        $ok = @mail($to, $enc(self::oneLine($subject)), $body, implode("\r\n", $headers), '-f' . $from);
        if (!$ok) {
            error_log("Mailer: mail() failed sending to $to");
        }
        return $ok;
    }

    /** Remove line breaks and control characters (prevents header injection). */
    public static function oneLine(string $s): string
    {
        return trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '');
    }
}
