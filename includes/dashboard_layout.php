<?php
/**
 * Πρότυπο Κοινού Dashboard (Layout Renderer)
 *
 * Παρέχει επαναχρησιμοποιήσιμες συναρτήσεις για την κεφαλίδα, το πλευρικό μενού
 * ανά ρόλο, το responsive συρτάρι κινητού και το κλείσιμο της διάταξης για το
 * dashboard.php και όλες τις σελίδες ρόλων.
 *
 * @package MunicipalLibrary\Includes
 */

declare(strict_types=1);

/**
 * Επιστρέφει ενσωματωμένο εικονίδιο SVG για ένα στοιχείο του μενού dashboard.
 *
 * @param string $name Όνομα εικονιδίου.
 * @return string Κώδικας SVG.
 */
function renderMenuIcon(string $name): string
{
    $icons = [
        'home'             => '<path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        'book-open'        => '<path d="M2 4h7a4 4 0 0 1 3 1.4A4 4 0 0 1 15 4h7v15h-7a3 3 0 0 0-3 3 3 3 0 0 0-3-3H2z"/>',
        'bookmark'         => '<path d="M19 21 12 16l-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>',
        'clock'            => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'library'          => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
        'calendar-check'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/>',
        'arrow-left-right' => '<path d="M8 3 4 7l4 4M4 7h16M16 21l4-4-4-4M20 17H4"/>',
        'users'            => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    ];

    $path = $icons[$name] ?? $icons['home'];
    return '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/**
 * Εμφανίζει το αρχικό τμήμα HTML του κοινού dashboard με βάση τον ρόλο του χρήστη.
 *
 * @param string $pageTitle  Τίτλος σελίδας στην καρτέλα και την επάνω μπάρα.
 * @param string $activePage Αναγνωριστικό ενεργού στοιχείου μενού.
 * @param string $basePath   Σχετικό πρόθεμα διαδρομής προς τη ρίζα ('' ή '../').
 * @return void
 */
function renderDashboardStart(string $pageTitle, string $activePage, string $basePath = ''): void
{
    $roleId      = (int) $_SESSION['role_id'];
    $username    = (string) $_SESSION['username'];
    $roleLabel   = getRoleLabel($roleId);
    $menuItems   = AccessControl::getMenuForRole($roleId, $basePath);
    $roleBadgeCl = $roleId === ROLE_LIBRARIAN ? 'badge-librarian' : 'badge-member';
    ?>
    <!DOCTYPE html>
    <html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($pageTitle) ?> — <?= e(APP_SHORT_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
    </head>
    <body class="dashboard-body">
        <div class="dashboard-shell">
            <aside class="dashboard-sidebar" id="dashboardSidebar" aria-label="Μενού Dashboard">
                <div class="sidebar-header">
                    <a href="<?= e($basePath) ?>index.php" class="brand brand-light">
                        <span class="brand-mark" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                            </svg>
                        </span>
                        <span class="brand-text">
                            <strong><?= e(APP_SHORT_NAME) ?></strong>
                            <small>Πίνακας Ελέγχου</small>
                        </span>
                    </a>
                    <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Κλείσιμο μενού">&times;</button>
                </div>

                <div class="sidebar-user">
                    <div class="user-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($username, 0, 1))) ?></div>
                    <div class="user-meta">
                        <span class="user-name"><?= e($username) ?></span>
                        <span class="role-badge <?= e($roleBadgeCl) ?>"><?= e($roleLabel) ?></span>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <p class="sidebar-section-label">Μενού <?= e($roleId === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμου' : 'Μέλους') ?></p>
                    <?php foreach ($menuItems as $item): ?>
                        <a href="<?= e($item['href']) ?>" class="sidebar-link <?= $activePage === $item['id'] ? 'is-active' : '' ?>">
                            <?= renderMenuIcon($item['icon']) ?>
                            <span><?= e($item['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="sidebar-footer">
                    <a href="<?= e($basePath) ?>index.php" class="sidebar-link">
                        <span>&larr; Δημόσια Σελίδα</span>
                    </a>
                    <a href="<?= e($basePath) ?>logout.php" class="sidebar-link sidebar-logout">
                        <span>Αποσύνδεση</span>
                    </a>
                </div>
            </aside>

            <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

            <div class="dashboard-main">
                <header class="dashboard-topbar">
                    <div class="topbar-left">
                        <button type="button" class="mobile-menu-btn" id="sidebarOpen" aria-label="Άνοιγμα πλευρικού μενού">
                            <span></span><span></span><span></span>
                        </button>
                        <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
                    </div>
                    <div class="topbar-right">
                        <span class="role-badge <?= e($roleBadgeCl) ?>"><?= e($roleLabel) ?></span>
                        <a href="<?= e($basePath) ?>logout.php" class="btn btn-outline btn-sm">Αποσύνδεση</a>
                    </div>
                </header>

                <main class="dashboard-content">
    <?php
}

/**
 * Εμφανίζει το τελικό τμήμα HTML του κοινού dashboard και φορτώνει το main.js.
 *
 * @param string $basePath Σχετικό πρόθεμα διαδρομής προς τη ρίζα ('' ή '../').
 * @return void
 */
function renderDashboardEnd(string $basePath = ''): void
{
    ?>
                </main>
            </div>
        </div>
        <script src="<?= e($basePath) ?>assets/js/main.js"></script>
    </body>
    </html>
    <?php
}
