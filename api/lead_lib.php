<?php

declare(strict_types=1);

const LEAD_MAX_BODY_BYTES = 4096;
const LEAD_MIN_FORM_AGE_MS = 2000;
const LEAD_MAX_FORM_AGE_MS = 7200000;

/**
 * @return array{ok: bool, error?: string, email?: string}
 */
function validate_lead_payload(array $payload, int $nowMs): array
{
    if (($payload['company'] ?? '') !== '') {
        return ['ok' => false, 'error' => 'invalid_submission'];
    }

    if (($payload['consent'] ?? false) !== true) {
        return ['ok' => false, 'error' => 'consent_required'];
    }

    $startedAt = $payload['started_at'] ?? null;
    if (!is_int($startedAt) && !is_float($startedAt)) {
        return ['ok' => false, 'error' => 'invalid_submission'];
    }

    $age = $nowMs - (int) $startedAt;
    if ($age < LEAD_MIN_FORM_AGE_MS || $age > LEAD_MAX_FORM_AGE_MS) {
        return ['ok' => false, 'error' => 'invalid_submission'];
    }

    $email = trim((string) ($payload['email'] ?? ''));
    if (
        $email === ''
        || strlen($email) > 254
        || preg_match('/[\r\n]/', $email) === 1
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    ) {
        return ['ok' => false, 'error' => 'invalid_email'];
    }

    return ['ok' => true, 'email' => $email];
}

function create_lead_id(DateTimeImmutable $now): string
{
    return 'PL-' . $now->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function encode_mail_subject(string $subject): string
{
    if (function_exists('mb_encode_mimeheader')) {
        return mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n");
    }

    return '=?UTF-8?B?' . base64_encode($subject) . '?=';
}

/**
 * @return array{subject: string, body: string, headers: string}
 */
function build_lead_mail(string $leadId, string $email, DateTimeImmutable $now): array
{
    $subject = encode_mail_subject("Новая заявка Primelab AI — {$leadId}");
    $body = implode("\r\n", [
        'Новая заявка с сайта Primelab AI.',
        '',
        "ID: {$leadId}",
        'Канал: website',
        'Получено: ' . $now->format(DateTimeInterface::ATOM),
        "Email: {$email}",
        'Согласие на обработку email: да',
        '',
        'Режим обработки: теневой.',
        'Следующий шаг: создать внутреннюю карточку и передать координатору.',
    ]);
    $headers = implode("\r\n", [
        'From: Primelab AI Website <noreply@ivshini4.beget.tech>',
        "Reply-To: {$email}",
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Primelab-Lead-ID: ' . $leadId,
    ]);

    return ['subject' => $subject, 'body' => $body, 'headers' => $headers];
}
