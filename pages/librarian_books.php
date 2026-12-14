<?php
/**
 * Σελίδα Placeholder Βιβλιοθηκονόμου — Διαχείριση Βιβλίων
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

renderDashboardStart('Διαχείριση Βιβλίων', 'librarian_books', '../');
renderPlaceholderPanel(
    'Διαχείριση Βιβλίων & Αντιτύπων',
    'Εδώ οι βιβλιοθηκονόμοι θα προσθέτουν, θα επεξεργάζονται και θα διαχειρίζονται τα αντίτυπα βιβλίων του καταλόγου και την κατάσταση διαθεσιμότητάς τους.',
    'Βιβλιοθηκονόμος'
);
renderDashboardEnd('../');
