<?php

declare(strict_types=1);

require_once __DIR__ . '/../api/lead_lib.php';

function assert_true(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$now = 1_800_000_000_000;
$valid = [
    'email' => 'client@example.com',
    'company' => '',
    'started_at' => $now - 5000,
    'consent' => true,
];

assert_true(validate_lead_payload($valid, $now)['ok'], 'valid lead accepted');

$badEmail = $valid;
$badEmail['email'] = "client@example.com\r\nBcc: victim@example.com";
assert_true(!validate_lead_payload($badEmail, $now)['ok'], 'header injection rejected');

$bot = $valid;
$bot['company'] = 'spam';
assert_true(!validate_lead_payload($bot, $now)['ok'], 'honeypot rejected');

$tooFast = $valid;
$tooFast['started_at'] = $now - 100;
assert_true(!validate_lead_payload($tooFast, $now)['ok'], 'fast submission rejected');

$withoutConsent = $valid;
$withoutConsent['consent'] = false;
assert_true(!validate_lead_payload($withoutConsent, $now)['ok'], 'missing consent rejected');

$mail = build_lead_mail(
    'PL-TEST-123456',
    'client@example.com',
    new DateTimeImmutable('2026-07-27T12:00:00+03:00')
);
assert_true(str_contains($mail['headers'], 'Reply-To: client@example.com'), 'reply-to set');
assert_true(
    str_contains($mail['headers'], 'From: Primelab AI Website <noreply@ivshini4.beget.tech>'),
    'sender aligns with Beget transport'
);
assert_true(str_contains($mail['body'], 'Режим обработки: теневой.'), 'shadow mode marked');

fwrite(STDOUT, "OK: lead validation tests passed\n");
