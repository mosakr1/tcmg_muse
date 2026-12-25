<?php

namespace App\Support;

use App\Mail\SiteNotificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Shared helpers for the public site forms (phone format, client category, mail). */
class SiteForms
{
    /** International phone: optional +, 7-15 digits, spaces/dashes/parentheses allowed between digits. */
    public const PHONE_REGEX = '/^\+?(?:[\s\-()]?\d){7,15}$/';

    /** Canonical (Arabic) client-category values, as stored in the DB. */
    public const CLIENT_CATEGORIES = ['أفراد', 'مؤسسات وشركات'];

    /** English labels accepted from /en forms, mapped to the canonical value. */
    public const CLIENT_CATEGORIES_EN = [
        'Individuals' => 'أفراد',
        'Individual' => 'أفراد',
        'Institutions & Companies' => 'مؤسسات وشركات',
        'Institutions and Companies' => 'مؤسسات وشركات',
        'Companies' => 'مؤسسات وشركات',
    ];

    public static function normalizeClientCategory(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        $value = trim($value);

        return self::CLIENT_CATEGORIES_EN[$value] ?? $value;
    }

    /** @return string[] all accepted client-category inputs (AR + EN labels) */
    public static function clientCategoryInputs(): array
    {
        return array_merge(self::CLIENT_CATEGORIES, array_keys(self::CLIENT_CATEGORIES_EN));
    }

    /**
     * True only when a real mail transport is configured. With the default
     * log/null mailer (or SMTP without host+username) notifications are
     * written to the log instead of being sent, so nothing fails silently
     * and no fake "sent" state is produced. The array mailer (tests) counts
     * as configured so Mail::fake assertions work.
     */
    public static function mailConfigured(): bool
    {
        $mailer = config('mail.default');
        if (! $mailer || in_array($mailer, ['log', 'null'], true)) {
            return false;
        }
        if ($mailer === 'smtp') {
            return filled(config('mail.mailers.smtp.host'))
                && filled(config('mail.mailers.smtp.username'));
        }

        return true;
    }

    /**
     * Send a notification mailable when mail is configured; otherwise log it.
     * Never throws: a mail failure must not lose the saved record.
     *
     * @param  string[]  $lines
     */
    public static function notify(string $to, string $subject, array $lines, ?string $replyToEmail = null, ?string $replyToName = null): void
    {
        if (! self::mailConfigured()) {
            Log::info('TCMG site notification (mail not configured, logged only)', [
                'to' => $to,
                'subject' => $subject,
                'lines' => $lines,
            ]);

            return;
        }

        try {
            Mail::to($to)->send(new SiteNotificationMail($subject, $lines, $replyToEmail, $replyToName));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
