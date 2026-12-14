<?php
/**
 * Διαχειριστής Σύνδεσης Βάσης Δεδομένων (Πρότυπο Singleton PDO)
 *
 * Παρέχει μία μοναδική επαναχρησιμοποιήσιμη σύνδεση PDO με διαχείριση σφαλμάτων
 * μέσω εξαιρέσεων (exceptions), συσχετιστικούς πίνακες αποτελεσμάτων και
 * πραγματικά prepared statements για προστασία από SQL Injection.
 *
 * @package MunicipalLibrary\Classes
 */

declare(strict_types=1);

class Database
{
    /** @var PDO|null Μοναδικό στιγμιότυπο σύνδεσης PDO (Singleton) */
    private static ?PDO $instance = null;

    /**
     * Ιδιωτικός κατασκευαστής ώστε να μην επιτρέπεται άμεση δημιουργία αντικειμένου.
     */
    private function __construct() {}

    /**
     * Αποτροπή κλωνοποίησης του μοναδικού στιγμιότυπου σύνδεσης.
     */
    private function __clone() {}

    /**
     * Επιστρέφει την ενεργή σύνδεση PDO με τη βάση δεδομένων, δημιουργώντας την στην πρώτη κλήση.
     *
     * @return PDO Ενεργή σύνδεση PDO.
     * @throws RuntimeException Σε περίπτωση αποτυχίας σύνδεσης με τον MySQL/MariaDB server.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log('Σφάλμα Σύνδεσης Βάσης Δεδομένων: ' . $e->getMessage());
                throw new RuntimeException(
                    'Αδυναμία σύνδεσης με τη βάση δεδομένων. Βεβαιωθείτε ότι η υπηρεσία MySQL/MariaDB είναι ενεργή και έχει εισαχθεί το αρχείο library_db.sql.'
                );
            }
        }

        return self::$instance;
    }
}
