<?php
/**
 * Κοινό Dashboard Εφαρμογής με Έλεγχο Ρόλων (RBAC)
 *
 * Προσβάσιμο αποκλειστικά σε συνδεδεμένους χρήστες. Εμφανίζει δυναμικά το μενού
 * και τις κάρτες ενεργειών ανάλογα με το $_SESSION['role_id'] (Μέλος ή Βιβλιοθηκονόμος).
 *
 * @package MunicipalLibrary
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/AccessControl.php';
require_once __DIR__ . '/includes/dashboard_layout.php';

AccessControl::requireLogin('');

$roleId    = (int) $_SESSION['role_id'];
$username  = (string) $_SESSION['username'];
$userId    = (int) $_SESSION['user_id'];
$roleLabel = getRoleLabel($roleId);
$menuItems = AccessControl::getMenuForRole($roleId, '');

renderDashboardStart('Αρχική Dashboard', 'dashboard', '');
?>

<section class="welcome-banner">
    <div>
        <span class="eyebrow">Ενεργή Συνεδρία (Session)</span>
        <h2>Καλώς ήρθατε, <?= e($username) ?>!</h2>
        <p>
            Έχετε συνδεθεί με ρόλο <strong><?= e($roleLabel) ?></strong>.
            Από το πλευρικό μενού μπορείτε να πλοηγηθείτε στις διαθέσιμες ενότητες του ρόλου σας.
        </p>
    </div>
    <div class="session-pill">
        <span>ID: #<?= e($userId) ?></span>
        <span>Role ID: <?= e($roleId) ?></span>
    </div>
</section>

<section class="dashboard-cards-grid" aria-label="Ενότητες Ρόλου">
    <?php foreach ($menuItems as $item): ?>
        <?php if ($item['id'] === 'dashboard') continue; ?>
        <article class="dash-card">
            <div class="dash-card-icon"><?= renderMenuIcon($item['icon']) ?></div>
            <h3><?= e($item['label']) ?></h3>
            <p>
                Ενότητα προσβάσιμη αποκλειστικά για τον ρόλο <strong><?= e($roleLabel) ?></strong>.
                Η πλήρης λειτουργικότητα θα υλοποιηθεί στο Μέρος Β' της εργασίας.
            </p>
            <a href="<?= e($item['href']) ?>" class="btn btn-outline btn-sm">Άνοιγμα Ενότητας &rarr;</a>
        </article>
    <?php endforeach; ?>
</section>

<section class="rbac-info-card">
    <div>
        <h3>Έλεγχος Πρόσβασης βάσει Ρόλων (RBAC)</h3>
        <p>
            Το σύστημα επαληθεύει σε κάθε προστατευμένη σελίδα το ενεργό session και το <code>role_id</code> του χρήστη.
            Σε απόπειρα πρόσβασης σε σελίδα άλλου ρόλου, ο server επιστρέφει κωδικό <code>HTTP 403</code> και μήνυμα <strong>Forbidden Action</strong>.
        </p>
    </div>
    <?php if ($roleId === ROLE_MEMBER): ?>
        <a href="pages/librarian_books.php" class="btn btn-outline btn-sm">Δοκιμή Σελίδας Βιβλιοθηκονόμου (403)</a>
    <?php else: ?>
        <a href="pages/member_catalog.php" class="btn btn-outline btn-sm">Δοκιμή Σελίδας Μέλους (403)</a>
    <?php endif; ?>
</section>

<?php renderDashboardEnd(''); ?>
