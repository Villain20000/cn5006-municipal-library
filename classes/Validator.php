<?php
/**
 * Κλάση Ελέγχου Εγκυρότητας Δεδομένων στον Server (Server-Side Validator)
 *
 * Ελέγχει τα πεδία των φορμών εγγραφής και σύνδεσης στον server ως υποχρεωτικό
 * επίπεδο ασφαλείας που συμπληρώνει τον έλεγχο JavaScript στον browser.
 *
 * @package MunicipalLibrary\Classes
 */

declare(strict_types=1);

class Validator
{
    /** @var array<string, string> Συσχετιστικός πίνακας σφαλμάτων ανά πεδίο φόρμας */
    private array $errors = [];

    /**
     * Ελέγχει όλα τα πεδία της φόρμας εγγραφής χρήστη.
     *
     * @param array<string, mixed> $data Τα υποβληθέντα δεδομένα της φόρμας εγγραφής.
     * @return bool Επιστρέφει true αν όλα τα πεδία είναι έγκυρα, αλλιώς false.
     */
    public function validateRegistration(array $data): bool
    {
        $this->errors = [];

        $username        = trim((string) ($data['username'] ?? ''));
        $email           = trim((string) ($data['email'] ?? ''));
        $password        = (string) ($data['password'] ?? '');
        $confirmPassword = (string) ($data['confirm_password'] ?? '');
        $roleId          = (int) ($data['role_id'] ?? 0);
        $regCode         = strtoupper(trim((string) ($data['registration_code'] ?? '')));

        // Έλεγχος ονόματος χρήστη (Username)
        if ($username === '') {
            $this->errors['username'] = 'Το όνομα χρήστη (Username) είναι υποχρεωτικό.';
        } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $this->errors['username'] = 'Το Username πρέπει να έχει από 3 έως 50 χαρακτήρες.';
        } elseif (!preg_match('/^[a-zA-Z0-9._-]+$/', $username)) {
            $this->errors['username'] = 'Το Username μπορεί να περιέχει μόνο λατινικούς χαρακτήρες, αριθμούς και ., _, -.';
        }

        // Έλεγχος διεύθυνσης Email
        if ($email === '') {
            $this->errors['email'] = 'Η διεύθυνση Email είναι υποχρεωτική.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
            $this->errors['email'] = 'Παρακαλούμε εισάγετε μια έγκυρη διεύθυνση Email.';
        }

        // Έλεγχος ισχύος κωδικού πρόσβασης
        if ($password === '') {
            $this->errors['password'] = 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
        } elseif (mb_strlen($password) < 8) {
            $this->errors['password'] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $this->errors['password'] = 'Ο κωδικός πρόσβασης πρέπει να περιέχει τουλάχιστον ένα γράμμα και έναν αριθμό.';
        }

        // Έλεγχος επιβεβαίωσης κωδικού (εφόσον έχει συμπληρωθεί)
        if ($confirmPassword !== '' && $password !== $confirmPassword) {
            $this->errors['confirm_password'] = 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
        }

        // Έλεγχος επιλεγμένου ρόλου
        if (!in_array($roleId, [ROLE_MEMBER, ROLE_LIBRARIAN], true)) {
            $this->errors['role_id'] = 'Επιλέξτε έναν έγκυρο ρόλο (Μέλος ή Βιβλιοθηκονόμος).';
        }

        // Έλεγχος ειδικού κωδικού εγγραφής σε αντιστοιχία με τον επιλεγμένο ρόλο
        if ($regCode === '') {
            $this->errors['registration_code'] = 'Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.';
        } elseif (isset(REGISTRATION_CODES[$roleId]) && $regCode !== REGISTRATION_CODES[$roleId]) {
            $this->errors['registration_code'] = 'Μη έγκυρος κωδικός εγγραφής για τον επιλεγμένο ρόλο. Η εγγραφή απορρίφθηκε.';
        }

        return empty($this->errors);
    }

    /**
     * Ελέγχει τα πεδία της φόρμας σύνδεσης χρήστη.
     *
     * @param array<string, mixed> $data Τα υποβληθέντα δεδομένα της φόρμας σύνδεσης.
     * @return bool Επιστρέφει true αν τα πεδία είναι έγκυρα, αλλιώς false.
     */
    public function validateLogin(array $data): bool
    {
        $this->errors = [];

        $email    = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($email === '') {
            $this->errors['email'] = 'Η διεύθυνση Email είναι υποχρεωτική.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Εισάγετε μια έγκυρη διεύθυνση Email.';
        }

        if ($password === '') {
            $this->errors['password'] = 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
        }

        return empty($this->errors);
    }

    /**
     * Επιστρέφει όλα τα σφάλματα εγκυρότητας που καταγράφηκαν στον τελευταίο έλεγχο.
     *
     * @return array<string, string> Πίνακας με ζεύγη [όνομα_πεδίου => μήνυμα_σφάλματος].
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
