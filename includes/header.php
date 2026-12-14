<?php
/**
 * Πρότυπο Κεφαλίδας Δημόσιων Σελίδων & Σελίδων Αυθεντικοποίησης
 *
 * Αναμένει προαιρετικές μεταβλητές πριν την ενσωμάτωση:
 * - string $pageTitle   Τίτλος εγγράφου (browser tab)
 * - string $activeNav   Ενεργό στοιχείο πλοήγησης ('home', 'login', 'register')
 * - bool   $loadLeaflet Αν θα φορτωθούν τα αρχεία CSS/JS του Leaflet.js
 *
 * @package MunicipalLibrary\Includes
 */

declare(strict_types=1);

$pageTitle   = $pageTitle ?? APP_NAME;
$activeNav   = $activeNav ?? '';
$loadLeaflet = $loadLeaflet ?? false;
$isLoggedIn  = Auth::isLoggedIn();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Δημοτική Βιβλιοθήκη Αθηνών — Ηλεκτρονικές υπηρεσίες μελών, κατάλογος βιβλίων, κρατήσεις και δανεισμοί.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <?php if ($loadLeaflet): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="<?= e(APP_NAME) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong><?= e(APP_SHORT_NAME) ?></strong>
                    <small>Δήμος Αθηναίων</small>
                </span>
            </a>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Άνοιγμα μενού" aria-expanded="false" aria-controls="primaryNav">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primaryNav" aria-label="Κύρια πλοήγηση">
                <a href="index.php#about" class="nav-link <?= $activeNav === 'home' ? 'is-active' : '' ?>">Σχετικά</a>
                <a href="index.php#services" class="nav-link">Υπηρεσίες</a>
                <a href="index.php#location" class="nav-link">Τοποθεσία &amp; Ωράριο</a>

                <div class="nav-actions">
                    <?php if ($isLoggedIn): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-sm">Dashboard (<?= e($_SESSION['username']) ?>)</a>
                        <a href="logout.php" class="btn btn-outline btn-sm">Αποσύνδεση</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline btn-sm <?= $activeNav === 'login' ? 'is-active' : '' ?>">Σύνδεση</a>
                        <a href="register.php" class="btn btn-primary btn-sm <?= $activeNav === 'register' ? 'is-active' : '' ?>">Εγγραφή</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
