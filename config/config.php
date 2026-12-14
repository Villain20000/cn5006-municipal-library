<?php
/**
 * Αρχείο Ρυθμίσεων Εφαρμογής
 *
 * Ορίζει τις παραμέτρους σύνδεσης με τη βάση δεδομένων, τα αναγνωριστικά ρόλων,
 * τους ειδικούς κωδικούς εγγραφής και τις καθολικές ρυθμίσεις συνεδρίας (session)
 * για τη διαδικτυακή εφαρμογή της Δημοτικής Βιβλιοθήκης.
 *
 * @package MunicipalLibrary
 * @version 1.0.0
 */

declare(strict_types=1);

// Αποτροπή απευθείας πρόσβασης στο αρχείο ρυθμίσεων από τον browser
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden Action');
}

// Παράμετροι σύνδεσης βάσης δεδομένων (προεπιλεγμένες ρυθμίσεις XAMPP / WAMP / MariaDB)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'municipal_library');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Αναγνωριστικά ρόλων που αντιστοιχούν στον πίνακα `roles` της βάσης δεδομένων
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Επίσημοι ειδικοί κωδικοί εγγραφής από τη Διεύθυνση της Βιβλιοθήκης
define('REGISTRATION_CODES', [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
]);

// Μεταδεδομένα εφαρμογής
define('APP_NAME', 'Δημοτική Βιβλιοθήκη Αθηνών');
define('APP_SHORT_NAME', 'Δημοτική Βιβλιοθήκη');

// Ασφαλείς παράμετροι για το cookie συνεδρίας (PHP session)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
