<?php
/**
 * Διαχειριστής Ελέγχου Πρόσβασης βάσει Ρόλων (RBAC — Role-Based Access Control)
 *
 * Επιβάλλει τον έλεγχο αυθεντικοποίησης, την εξουσιοδότηση σελίδων ανά ρόλο,
 * την απόκριση σφάλματος «Forbidden Action» (HTTP 403) σε μη εξουσιοδοτημένη
 * πρόσβαση και την παραγωγή του κατάλληλου μενού dashboard ανά ρόλο.
 *
 * @package MunicipalLibrary\Classes
 */

declare(strict_types=1);

class AccessControl
{
    /**
     * Διασφαλίζει ότι ο επισκέπτης διαθέτει ενεργό session· αλλιώς τον ανακατευθύνει στο login.php.
     *
     * @param string $basePath Σχετικό πρόθεμα διαδρομής προς τη ρίζα (π.χ. '' ή '../').
     * @return void
     */
    public static function requireLogin(string $basePath = ''): void
    {
        if (!Auth::isLoggedIn()) {
            setFlash('warning', 'Παρακαλούμε συνδεθείτε για να αποκτήσετε πρόσβαση στο σύστημα.');
            header('Location: ' . $basePath . 'login.php');
            exit;
        }
    }

    /**
     * Περιορίζει την πρόσβαση σε μία σελίδα αποκλειστικά σε συγκεκριμένο ρόλο.
     *
     * Αν ο χρήστης δεν είναι συνδεδεμένος, ανακατευθύνεται στη σελίδα σύνδεσης.
     * Αν είναι συνδεδεμένος με διαφορετικό ρόλο, επιστρέφει HTTP 403 και «Forbidden Action».
     *
     * @param int    $requiredRoleId Το αναγνωριστικό ρόλου που απαιτείται για τη σελίδα.
     * @param string $basePath       Σχετικό πρόθεμα διαδρομής προς τη ρίζα.
     * @return void
     */
    public static function requireRole(int $requiredRoleId, string $basePath = '../'): void
    {
        self::requireLogin($basePath);

        if ((int) $_SESSION['role_id'] !== $requiredRoleId) {
            self::renderForbidden($basePath);
        }
    }

    /**
     * Επιστρέφει τα στοιχεία του πλευρικού μενού που αντιστοιχούν στον δοθέντα ρόλο.
     *
     * @param int    $roleId   Αναγνωριστικό ρόλου χρήστη (ROLE_MEMBER ή ROLE_LIBRARIAN).
     * @param string $basePath Σχετικό πρόθεμα διαδρομής προς τη ρίζα.
     * @return array<int, array{id: string, label: string, href: string, icon: string}> Λίστα επιλογών μενού.
     */
    public static function getMenuForRole(int $roleId, string $basePath = ''): array
    {
        $common = [
            [
                'id'    => 'dashboard',
                'label' => 'Αρχική Dashboard',
                'href'  => $basePath . 'dashboard.php',
                'icon'  => 'home',
            ],
        ];

        if ($roleId === ROLE_MEMBER) {
            return array_merge($common, [
                [
                    'id'    => 'member_catalog',
                    'label' => 'Κατάλογος Βιβλίων',
                    'href'  => $basePath . 'pages/member_catalog.php',
                    'icon'  => 'book-open',
                ],
                [
                    'id'    => 'member_reservations',
                    'label' => 'Οι Κρατήσεις μου',
                    'href'  => $basePath . 'pages/member_reservations.php',
                    'icon'  => 'bookmark',
                ],
                [
                    'id'    => 'member_loans',
                    'label' => 'Οι Δανεισμοί μου',
                    'href'  => $basePath . 'pages/member_loans.php',
                    'icon'  => 'clock',
                ],
            ]);
        }

        if ($roleId === ROLE_LIBRARIAN) {
            return array_merge($common, [
                [
                    'id'    => 'librarian_books',
                    'label' => 'Διαχείριση Βιβλίων',
                    'href'  => $basePath . 'pages/librarian_books.php',
                    'icon'  => 'library',
                ],
                [
                    'id'    => 'librarian_reservations',
                    'label' => 'Διαχείριση Κρατήσεων',
                    'href'  => $basePath . 'pages/librarian_reservations.php',
                    'icon'  => 'calendar-check',
                ],
                [
                    'id'    => 'librarian_loans',
                    'label' => 'Διαχείριση Δανεισμών',
                    'href'  => $basePath . 'pages/librarian_loans.php',
                    'icon'  => 'arrow-left-right',
                ],
                [
                    'id'    => 'librarian_members',
                    'label' => 'Διαχείριση Μελών',
                    'href'  => $basePath . 'pages/librarian_members.php',
                    'icon'  => 'users',
                ],
            ]);
        }

        return $common;
    }

    /**
     * Αποστέλλει κωδικό κατάστασης HTTP 403 και εμφανίζει τη σελίδα σφάλματος «Forbidden Action».
     *
     * @param string $basePath Σχετικό πρόθεμα διαδρομής προς τη ρίζα.
     * @return never
     */
    public static function renderForbidden(string $basePath = '../'): never
    {
        http_response_code(403);
        $pageTitle = 'Forbidden Action — ' . APP_SHORT_NAME;
        ?>
        <!DOCTYPE html>
        <html lang="el">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= e($pageTitle) ?></title>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
        </head>
        <body class="forbidden-body">
            <main class="forbidden-card" role="alert">
                <div class="forbidden-badge">HTTP 403</div>
                <div class="forbidden-icon" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                    </svg>
                </div>
                <h1>Forbidden Action</h1>
                <p>Δεν έχετε τα απαραίτητα δικαιώματα πρόσβασης για αυτήν τη σελίδα. Ο τρέχων ρόλος σας (<strong><?= e($_SESSION['display_name'] ?? 'Χρήστης') ?></strong>) δεν επιτρέπει αυτήν την ενέργεια.</p>
                <div class="forbidden-actions">
                    <a href="<?= e($basePath) ?>dashboard.php" class="btn btn-primary">Επιστροφή στο Dashboard</a>
                    <a href="<?= e($basePath) ?>index.php" class="btn btn-outline">Αρχική Σελίδα</a>
                </div>
            </main>
        </body>
        </html>
        <?php
        exit;
    }
}
