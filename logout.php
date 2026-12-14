<?php
/**
 * Σελίδα Αποσύνδεσης Χρήστη (Logout)
 *
 * Καταστρέφει πλήρως το ενεργό PHP session και επιστρέφει τον χρήστη
 * στη δημόσια αρχική σελίδα (index.php).
 *
 * @package MunicipalLibrary
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Auth.php';

Auth::logout();

// Έναρξη νέας συνεδρίας μόνο για εμφάνιση μηνύματος επιβεβαίωσης αποσύνδεσης στο index.php
session_start();
setFlash('info', 'Αποσυνδεθήκατε επιτυχώς από το σύστημα.');

header('Location: index.php');
exit;
