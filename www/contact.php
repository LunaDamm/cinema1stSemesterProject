<?php
declare(strict_types=1);

session_start();
header('Cache-Control: no-store, private');

require_once __DIR__ . '/lib/ContactFormService.php';

$contactConfig = [
    'recipient' => '',
    'sender' => '',
];
$contactService = new ContactFormService($contactConfig);
$form = [
    'name' => '',
    'email' => '',
    'message' => '',
    'error' => null,
    'success' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = $contactService->submit($_POST, $_SESSION);
}

$challenge = $contactService->createChallenge($_SESSION);
$mailConfigured = $contactService->isConfigured();
$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

require __DIR__ . '/views/contact.php';
