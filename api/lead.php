<?php

declare(strict_types=1);

require_once __DIR__ . '/lead_lib.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
}

$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '') {
    $originHost = strtolower((string) parse_url($origin, PHP_URL_HOST));
    if (!in_array($originHost, ['primelab-ai.com', 'www.primelab-ai.com'], true)) {
        respond(403, ['ok' => false, 'error' => 'origin_not_allowed']);
    }
}

$contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($contentLength <= 0 || $contentLength > LEAD_MAX_BODY_BYTES) {
    respond(413, ['ok' => false, 'error' => 'invalid_body']);
}

$raw = file_get_contents('php://input', false, null, 0, LEAD_MAX_BODY_BYTES + 1);
if ($raw === false || strlen($raw) > LEAD_MAX_BODY_BYTES) {
    respond(400, ['ok' => false, 'error' => 'invalid_body']);
}

$contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
if (str_starts_with($contentType, 'application/json')) {
    try {
        $payload = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        respond(400, ['ok' => false, 'error' => 'invalid_body']);
    }
} else {
    parse_str($raw, $payload);
}

if (!is_array($payload)) {
    respond(400, ['ok' => false, 'error' => 'invalid_body']);
}

$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
$validation = validate_lead_payload($payload, (int) floor(microtime(true) * 1000));
if (!$validation['ok']) {
    respond(422, ['ok' => false, 'error' => $validation['error']]);
}

try {
    $leadId = create_lead_id($now);
} catch (Throwable) {
    respond(500, ['ok' => false, 'error' => 'temporary_failure']);
}

$message = build_lead_mail($leadId, $validation['email'], $now);
$accepted = mail(
    'mike@primelab-ai.com',
    $message['subject'],
    $message['body'],
    $message['headers']
);

if (!$accepted) {
    respond(503, ['ok' => false, 'error' => 'delivery_unavailable']);
}

respond(201, ['ok' => true, 'lead_id' => $leadId]);
