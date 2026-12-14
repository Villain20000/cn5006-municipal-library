<?php
/**
 * Σελίδα Placeholder Μέλους — Κατάλογος Βιβλίων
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

renderDashboardStart('Κατάλογος Βιβλίων', 'member_catalog', '../');
renderPlaceholderPanel(
    'Κατάλογος Βιβλίων',
    'Εδώ τα εγγεγραμμένα μέλη θα μπορούν να αναζητούν βιβλία ανά τίτλο, συγγραφέα ή κατηγορία, να βλέπουν τη διαθεσιμότητα κάθε αντιτύπου και να υποβάλλουν κράτηση.',
    'Μέλος Βιβλιοθήκης'
);
renderDashboardEnd('../');
