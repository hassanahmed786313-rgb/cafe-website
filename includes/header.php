<?php

/**
 * Starts a session if one is not already active.
 *
 * The session is used for maintaining user state across the website,
 * including authentication and flash messages.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Load shared helper functions used throughout the website.
 */
require_once __DIR__ . '/functions.php';

/**
 * Get the current page name so the navigation can highlight
 * the active page automatically.
 */
$page = getPageName();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Set the page title dynamically when a page-specific title is available. -->
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | Café Aurora' : 'Café Aurora'; ?></title>

    <!-- Basic description used by search engines and page previews. -->
    <meta name="description" content="Café Aurora serves artisan coffee, fresh pastries, and a warm community atmosphere.">

    <!-- Website favicon. -->
    <link rel="icon" type="image/svg+xml" href="<?= url('assets/images/favicon.svg') ?>">

    <!-- Open Graph metadata for social media link previews. -->
    <meta property="og:title" content="<?= isset($pageTitle) ? e($pageTitle) . ' | Café Aurora' : 'Café Aurora'; ?>">
    <meta property="og:description" content="Café Aurora serves artisan coffee, fresh pastries, and a warm community atmosphere.">
    <meta property="og:image" content="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=80">
    <meta property="og:type" content="website">

    <!-- Twitter card metadata for rich link previews. -->
    <meta name="twitter:card" content="summary_large_image">
    
    <!-- Preconnect to external font services to improve loading performance. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Website typography. -->
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap framework and Bootstrap Icons. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Main website stylesheet. -->
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>

    <!-- Page loading animation displayed while the website is loading. -->
    <div id="loader">
        <div class="loader-content">
            <div class="loader-diamond"></div>
            <div class="loader-wordmark">CAFÉ AURORA</div>
        </div>
    </div>

    <!-- Decorative announcement bar displayed above the main navigation. -->
    <div class="top-slider">
        <div class="top-slider-track">
            <span>☕ Brewing Happiness, One Perfect Cup at a Time — Café Aurora</span>
            <span>✦</span>
            <span>☕ Brewing Happiness, One Perfect Cup at a Time — Café Aurora</span>
            <span>✦</span>
        </div>
    </div>

    <!-- Main website header and navigation. -->
    <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
            <div class="container">

                <!-- Website brand/logo linking back to the homepage. -->
                <a class="navbar-brand" href="<?= url('index.php') ?>">
                    <span class="brand-mark">C</span>
                    Café Aurora
                </a>

                <!-- Mobile navigation toggle button. -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Main navigation links. -->
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                        <!-- Home navigation item with active-page highlighting. -->
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'index.php' ? 'active' : ''; ?>" href="<?= url('index.php') ?>">Home</a>
                        </li>

                        <!-- About dropdown containing the Reviews page. -->
                        <li class="nav-item dropdown nav-item-hover-dropdown">
                            <a class="nav-link <?= in_array($page, ['about.php', 'reviews.php'], true) ? 'active' : ''; ?>" href="<?= url('about.php') ?>">
                                About
                                <i class="bi bi-chevron-down dropdown-caret" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                            </a>

                            <!-- Reviews submenu. -->
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="<?= url('reviews.php') ?>">Reviews</a>
                                </li>
                            </ul>
                        </li>

                        <!-- Menu navigation item. -->
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'menu.php' ? 'active' : ''; ?>" href="<?= url('menu.php') ?>">Menu</a>
                        </li>

                        <!-- Order navigation item. -->
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'order.php' ? 'active' : ''; ?>" href="<?= url('order.php') ?>">Order</a>
                        </li>

                        <!-- Contact navigation item. -->
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'contact.php' ? 'active' : ''; ?>" href="<?= url('contact.php') ?>">Contact</a>
                        </li>

                        <!-- Admin login button. -->
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm ms-lg-3 mt-2 mt-lg-0" href="<?= url('admin/login.php') ?>">
                                <i class="bi bi-lock-fill me-1"></i>Admin
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

