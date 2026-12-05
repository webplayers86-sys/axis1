<?php

declare(strict_types=1);

/**
 * Independent card-service information portal configuration.
 * This portal is not affiliated with or endorsed by any bank.
 */

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_name('card_services_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('SITE_NAME', 'Axis Bank');
define('SITE_URL', '');
define('CONTACT_PHONE', '+919898989898');
define('CONTACT_PHONE_DISPLAY', '+91-9898989898');
define('CONTACT_EMAIL', 'webplayers86@gmail.com');
define('CONTACT_ADDRESS', 'Add your office address');
define('WHATSAPP_NUMBER', '919898989898');

define('SOCIAL_LINKS', [
    'facebook' => '#',
    'instagram' => '#',
    'linkedin' => '#',
    'youtube' => '#',
]);

define('PRIMARY_EMAIL', 'newjaibharat064@gmail.com');
define('SECONDARY_EMAIL', 'nextwhatindia17@gmail.com');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: 'webplayers86@gmail.com');
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');
define('SMTP_PORT', 465);
define('SMTP_ENCRYPTION', 'ssl');
define('SMTP_FROM_EMAIL', SMTP_USERNAME);
define('SMTP_FROM_NAME', SITE_NAME);

define('MAX_ENQUIRIES_PER_HOUR', 5);

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function site_url(string $path = ''): string
{
    $base = rtrim(SITE_URL, '/');

    return ($base ? $base . '/' : '') . ltrim($path, '/');
}
