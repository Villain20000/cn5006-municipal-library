<?php
/**
 * Σελίδα Placeholder Μέλους — Οι Δανεισμοί μου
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

renderDashboardStart('Οι Δανεισμοί μου', 'member_loans', '../');
renderPlaceholderPanel(
    'Οι Δανεισμοί μου',
    'Εδώ θα παρουσιάζονται οι τρέχοντες δανεισμοί του μέλους, οι ημερομηνίες επιστροφής καθώς και το πλήρες ιστορικό δανεισμών.',
    'Μέλος Βιβλιοθήκης'
);
renderDashboardEnd('../');
