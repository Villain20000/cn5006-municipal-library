<?php
/**
 * Σελίδα Placeholder Βιβλιοθηκονόμου — Διαχείριση Κρατήσεων
 *
 * Προσβάσιμη αυστηρά μόνο από χρήστες με ρόλο ROLE_LIBRARIAN μέσω AccessControl::requireRole().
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

AccessControl::requireRole(ROLE_LIBRARIAN, '../');

renderDashboardStart('Διαχείριση Κρατήσεων', 'librarian_reservations', '../');
renderPlaceholderPanel(
    'Διαχείριση Κρατήσεων Μελών',
    'Εδώ οι βιβλιοθηκονόμοι θα ελέγχουν τις ενεργές κρατήσεις, θα τις μετατρέπουν σε δανεισμούς κατά την παραλαβή ή θα ακυρώνουν εκπρόθεσμες κρατήσεις.',
    'Βιβλιοθηκονόμος'
);
renderDashboardEnd('../');
