<?php
/**
 * Κοινές Βοηθητικές Συναρτήσεις (Helpers)
 *
 * Παρέχει συναρτήσεις ασφαλούς διαφυγής HTML (προστασία XSS), παραγωγής/ελέγχου
 * CSRF tokens και εμφάνισης προσωρινών μηνυμάτων ειδοποίησης (flash messages).
 *
 * @package MunicipalLibrary\Includes
 */

declare(strict_types=1);

/**
 * Κωδικοποιεί ειδικούς χαρακτήρες HTML για ασφαλή εμφάνιση κειμένου (αποτροπή XSS).
 *
 * @param string|int|null $value Η τιμή προς εμφάνιση.
 * @return string Ασφαλής συμβολοσειρά για εισαγωγή σε HTML.
 */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Δημιουργεί ή επιστρέφει το ενεργό CSRF token της τρέχουσας συνεδρίας.
 *
 * @return string Δεκαεξαδικό CSRF token μήκους 64 χαρακτήρων.
 */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Επαληθεύει το υποβληθέν CSRF token σε σύγκριση με αυτό της συνεδρίας.
 *
 * @param string|null $token Το token που στάλθηκε από τη φόρμα.
 * @return bool Επιστρέφει true αν ταιριάζει, αλλιώς false.
 */
function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Αποθηκεύει ένα προσωρινό μήνυμα ειδοποίησης (flash message) στη συνεδρία.
 *
 * @param string $type    Τύπος ειδοποίησης ('success', 'error', 'warning', 'info').
 * @param string $message Κείμενο μηνύματος προς τον χρήστη.
 * @return void
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Ανακτά και διαγράφει το εκκρεμές προσωρινό μήνυμα ειδοποίησης, αν υπάρχει.
 *
 * @return array{type: string, message: string}|null Πίνακας μηνύματος ή null.
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Επιστρέφει την ελληνική περιγραφή ρόλου με βάση το αναγνωριστικό του.
 *
 * @param int $roleId Αναγνωριστικό ρόλου.
 * @return string Ελληνική ονομασία ρόλου.
 */
function getRoleLabel(int $roleId): string
{
    return match ($roleId) {
        ROLE_MEMBER    => 'Μέλος Βιβλιοθήκης',
        ROLE_LIBRARIAN => 'Βιβλιοθηκονόμος',
        default        => 'Χρήστης',
    };
}
