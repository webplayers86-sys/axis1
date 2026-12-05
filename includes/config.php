<?php

declare(strict_types=1);
/**
 * Independent card-service information portal configuration.
 * This portal is not affiliated with or endorsed by any bank.
 */
date_default_timezone_set('Asia/Kolkata');
if (session_status() === PHP_SESSION_NONE) {
    session_name('card_services_session');
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
    session_start();
}
define('SITE_NAME', 'Axis Bank');
define('SITE_URL', ''); // Optional canonical base URL, e.g. https://example.com
define('CONTACT_PHONE', '+919898989898'); // Replace with verified phone
define('CONTACT_PHONE_DISPLAY', '+91-9898989898');
define('CONTACT_EMAIL', 'webplayers86@gmail.com'); // Replace with verified email
define('CONTACT_ADDRESS', 'Add your office address');
define('WHATSAPP_NUMBER', '919898989898'); // Digits only; replace before use
define('SOCIAL_LINKS', [
    'facebook' => '#',
    'instagram' => '#',
    'linkedin' => '#',
    'youtube' => '#'
]);
define('PRIMARY_EMAIL', 'newjaibharat064@gmail.com'); // Required: recipient 1
define('SECONDARY_EMAIL', 'nextwhatindia17@gmail.com'); // Required: recipient 2
define('SMTP_HOST', ''); // e.g. mail.example.com
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_PORT', 587);
define('SMTP_ENCRYPTION', 'tls'); // tls or ssl
define('SMTP_FROM_EMAIL', 'no-reply@example.com');
define('SMTP_FROM_NAME', SITE_NAME);
define('MAX_ENQUIRIES_PER_HOUR', 5);

function h(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function site_url(string $path = ''): string
{
    $base = rtrim(SITE_URL, '/');
    return ($base ? $base . '/' : '') . ltrim($path, '/');
}
