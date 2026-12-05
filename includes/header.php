<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ?? 'Axis Bank | Service Information') ?></title>
    <meta name="description" content="Independent card-service information and customer enquiry assistance. Never share your PIN, CVV, OTP or banking password.">
    <meta name="theme-color" content="#ad1f60">
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <header class="mobile-header">

        <a href="index.php" class="brand">
           
                <img src="assets/images/logo.webp" width="200" alt="">

        </a>

        <button class="menu-toggle"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <nav class="collapse mobile-nav" id="mainNav">
            <div class="nav-inner">
                <a href="index.php"><i class="bi bi-house"></i> Home</a>
                <a href="index.php#quick"><i class="bi bi-grid"></i> Quick Actions</a>
                <a href="index.php#services"><i class="bi bi-credit-card"></i> Services</a>
                <a href="index.php#support"><i class="bi bi-headset"></i> Support</a>
                <a href="application.php"><i class="bi bi-chat-square-text"></i> Send Enquiry</a>
            </div>
        </nav>

    </header>
    <main>