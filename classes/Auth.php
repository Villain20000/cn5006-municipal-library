<?php
/**
 * Υπηρεσία Αυθεντικοποίησης και Διαχείρισης Συνεδριών (Auth)
 *
 * Υλοποιεί την εγγραφή χρηστών με έλεγχο ειδικού κωδικού ρόλου, την ασφαλή
 * κρυπτογράφηση κωδικών με password_hash/password_verify, την επαλήθευση
 * διαπιστευτηρίων σύνδεσης και τη διαχείριση του κύκλου ζωής του PHP session.
 *
 * @package MunicipalLibrary\Classes
 */

declare(strict_types=1);

class Auth
{
    /** @var PDO Ενεργή σύνδεση με τη βάση δεδομένων */
    private PDO $db;

    /**
     * Αρχικοποιεί την υπηρεσία Auth με τη δοθείσα σύνδεση PDO.
     *
     * @param PDO $db Ενεργή σύνδεση βάσης δεδομένων.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Καταχωρεί νέο χρήστη μετά από έλεγχο εγκυρότητας, μοναδικότητας και κωδικού ρόλου.
     *
     * @param array<string, mixed> $data Δεδομένα φόρμας εγγραφής.
     * @return array{success: bool, errors: array<string, string>, message: string} Αποτέλεσμα εγγραφής.
     */
    public function register(array $data): array
    {
        $validator = new Validator();
        if (!$validator->validateRegistration($data)) {
            return [
                'success' => false,
                'errors'  => $validator->getErrors(),
                'message' => 'Παρακαλούμε διορθώστε τα σφάλματα στη φόρμα εγγραφής.',
            ];
        }

        $username = trim((string) $data['username']);
        $email    = strtolower(trim((string) $data['email']));
        $password = (string) $data['password'];
        $roleId   = (int) $data['role_id'];

        // Έλεγχος αν το username ή το email υπάρχει ήδη στη βάση δεδομένων
        $stmt = $this->db->prepare(
            'SELECT username, email FROM users WHERE username = :username OR email = :email LIMIT 1'
        );
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
        ]);
        $existing = $stmt->fetch();

        if ($existing !== false) {
            $errors = [];
            if (strcasecmp($existing['username'], $username) === 0) {
                $errors['username'] = 'Αυτό το Username χρησιμοποιείται ήδη.';
            }
            if (strcasecmp($existing['email'], $email) === 0) {
                $errors['email'] = 'Αυτή η διεύθυνση Email είναι ήδη καταχωρημένη.';
            }
            return [
                'success' => false,
                'errors'  => $errors,
                'message' => 'Ο λογαριασμός υπάρχει ήδη στο σύστημα.',
            ];
        }

        // Ασφαλής μετατροπή του κωδικού πρόσβασης σε hash (αλγόριθμος bcrypt)
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );
        $insert->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => $passwordHash,
            ':role_id'       => $roleId,
        ]);

        return [
            'success' => true,
            'errors'  => [],
            'message' => 'Η εγγραφή ολοκληρώθηκε επιτυχώς! Μπορείτε τώρα να συνδεθείτε.',
        ];
    }

    /**
     * Αυθεντικοποιεί χρήστη με email και κωδικό πρόσβασης και αρχικοποιεί το PHP session.
     *
     * Αποθηκεύει τα πεδία `user_id`, `username` και `role_id` στον πίνακα `$_SESSION`.
     *
     * @param array<string, mixed> $data Δεδομένα φόρμας σύνδεσης.
     * @return array{success: bool, errors: array<string, string>, message: string} Αποτέλεσμα σύνδεσης.
     */
    public function login(array $data): array
    {
        $validator = new Validator();
        if (!$validator->validateLogin($data)) {
            return [
                'success' => false,
                'errors'  => $validator->getErrors(),
                'message' => 'Παρακαλούμε συμπληρώστε σωστά τα στοιχεία σύνδεσης.',
            ];
        }

        $email    = strtolower(trim((string) $data['email']));
        $password = (string) $data['password'];

        $stmt = $this->db->prepare(
            'SELECT u.user_id, u.username, u.email, u.password_hash, u.role_id, r.role_name, r.display_name
             FROM users u
             INNER JOIN roles r ON u.role_id = r.role_id
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'errors'  => ['credentials' => 'Λανθασμένο email ή κωδικός πρόσβασης.'],
                'message' => 'Λανθασμένο email ή κωδικός πρόσβασης.',
            ];
        }

        // Αναγέννηση αναγνωριστικού συνεδρίας για αποτροπή επιθέσεων Session Fixation
        session_regenerate_id(true);

        // Υποχρεωτικές μεταβλητές συνεδρίας σύμφωνα με τις προδιαγραφές: user_id, username, role_id
        $_SESSION['user_id']      = (int) $user['user_id'];
        $_SESSION['username']     = (string) $user['username'];
        $_SESSION['role_id']      = (int) $user['role_id'];
        $_SESSION['role_name']    = (string) $user['role_name'];
        $_SESSION['display_name'] = (string) $user['display_name'];

        return [
            'success' => true,
            'errors'  => [],
            'message' => 'Επιτυχής σύνδεση.',
        ];
    }

    /**
     * Καταστρέφει πλήρως την ενεργή συνεδρία χρήστη και διαγράφει το cookie συνεδρίας.
     *
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Ελέγχει αν υπάρχει ενεργός συνδεδεμένος χρήστης στο τρέχον session.
     *
     * @return bool Επιστρέφει true αν ο χρήστης είναι συνδεδεμένος, αλλιώς false.
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
    }
}
