<?php
/**
 * Σελίδα Placeholder Μέλους — Οι Κρατήσεις μου
 *
 * Προσβάσιμη αυστηρά μόνο από χρήστες με ρόλο ROLE_MEMBER μέσω AccessControl::requireRole().
 *
 * @package MunicipalLibrary\Pages
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/AccessControl.php';
require_once __DIR__ . '/../includes/dashboard_layout.php';
require_once __DIR__ . '/../includes/placeholder_view.php';

AccessControl::requireRole(ROLE_MEMBER, '../');

renderDashboardStart('Οι Κρατήσεις μου', 'member_reservations', '../');
renderPlaceholderPanel(
    'Οι Κρατήσεις μου',
    'Εδώ θα εμφανίζονται οι ενεργές και παλαιότερες κρατήσεις αντιτύπων του μέλους, με ημερομηνία λήξης και δυνατότητα ακύρωσης.',
    'Μέλος Βιβλιοθήκης'
);
renderDashboardEnd('../');
