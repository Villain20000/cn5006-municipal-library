<?php
/**
 * Σελίδα Εγγραφής Χρήστη
 *
 * Επιτρέπει την εγγραφή νέων Μελών και Βιβλιοθηκονόμων με username, email,
 * κωδικό πρόσβασης, επιλογή ρόλου και ειδικό κωδικό εγγραφής (MEMB2026 / LIBR2026).
 * Εφαρμόζει έλεγχο εγκυρότητας τόσο στον browser (JavaScript) όσο και στον server (PHP).
 *
 * @package MunicipalLibrary
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Validator.php';
require_once __DIR__ . '/classes/Auth.php';

// Ανακατεύθυνση ήδη συνδεδεμένων χρηστών στο dashboard
if (Auth::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors   = [];
$feedback = null;
$formData = [
    'username'          => '',
    'email'             => '',
    'role_id'           => (string) ROLE_MEMBER,
    'registration_code' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['username']          = trim((string) ($_POST['username'] ?? ''));
    $formData['email']             = trim((string) ($_POST['email'] ?? ''));
    $formData['role_id']           = (string) ($_POST['role_id'] ?? ROLE_MEMBER);
    $formData['registration_code'] = trim((string) ($_POST['registration_code'] ?? ''));

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $feedback = ['type' => 'error', 'message' => 'Μη έγκυρο αίτημα ασφαλείας (CSRF). Δοκιμάστε ξανά.'];
    } else {
        try {
            $auth   = new Auth(Database::getConnection());
            $result = $auth->register($_POST);

            if ($result['success']) {
                setFlash('success', $result['message']);
                header('Location: login.php');
                exit;
            }

            $errors   = $result['errors'];
            $feedback = ['type' => 'error', 'message' => $result['message']];
        } catch (RuntimeException $ex) {
            $feedback = ['type' => 'error', 'message' => $ex->getMessage()];
        }
    }
}

$pageTitle      = 'Εγγραφή Χρήστη — ' . APP_SHORT_NAME;
$activeNav      = 'register';
$loadValidation = true;

require_once __DIR__ . '/includes/header.php';
?>

<main class="auth-main">
    <div class="container">
        <div class="auth-card auth-card-wide">
            <div class="auth-header">
                <span class="eyebrow">Νέος Λογαριασμός</span>
                <h1>Εγγραφή στη Βιβλιοθήκη</h1>
                <p>Συμπληρώστε τα στοιχεία σας και τον ειδικό κωδικό εγγραφής που παρέχεται από τη Διεύθυνση.</p>
            </div>

            <?php if ($feedback !== null): ?>
                <div class="alert alert-<?= e($feedback['type']) ?>" role="alert">
                    <?= e($feedback['message']) ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" class="auth-form" method="POST" action="register.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                <div class="form-row-2">
                    <div class="form-group <?= isset($errors['username']) ? 'has-error' : '' ?>">
                        <label for="username">Username <span class="req">*</span></label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?= e($formData['username']) ?>"
                            placeholder="π.χ. maria_pap"
                            autocomplete="username"
                            required
                            minlength="3"
                            maxlength="50"
                        >
                        <span class="field-error" id="usernameError"><?= e($errors['username'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label for="email">Email <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($formData['email']) ?>"
                            placeholder="name@example.gr"
                            autocomplete="email"
                            required
                        >
                        <span class="field-error" id="emailError"><?= e($errors['email'] ?? '') ?></span>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
                        <label for="password">Κωδικός Πρόσβασης <span class="req">*</span></label>
                        <div class="password-field">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Τουλάχιστον 8 χαρακτήρες"
                                autocomplete="new-password"
                                required
                                minlength="8"
                            >
                            <button type="button" class="toggle-password" data-target="password" aria-label="Εμφάνιση κωδικού">Εμφάνιση</button>
                        </div>
                        <span class="field-hint">Τουλάχιστον 8 χαρακτήρες με γράμματα και αριθμούς.</span>
                        <span class="field-error" id="passwordError"><?= e($errors['password'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                        <label for="confirm_password">Επιβεβαίωση Κωδικού <span class="req">*</span></label>
                        <div class="password-field">
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Επαναλάβετε τον κωδικό"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Εμφάνιση κωδικού">Εμφάνιση</button>
                        </div>
                        <span class="field-error" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></span>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group <?= isset($errors['role_id']) ? 'has-error' : '' ?>">
                        <label for="role_id">Επιλογή Ρόλου <span class="req">*</span></label>
                        <select id="role_id" name="role_id" required>
                            <option value="<?= ROLE_MEMBER ?>" <?= (int) $formData['role_id'] === ROLE_MEMBER ? 'selected' : '' ?>>Μέλος Βιβλιοθήκης</option>
                            <option value="<?= ROLE_LIBRARIAN ?>" <?= (int) $formData['role_id'] === ROLE_LIBRARIAN ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                        </select>
                        <span class="field-error" id="roleError"><?= e($errors['role_id'] ?? '') ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['registration_code']) ? 'has-error' : '' ?>">
                        <label for="registration_code">Ειδικός Κωδικός Εγγραφής <span class="req">*</span></label>
                        <input
                            type="text"
                            id="registration_code"
                            name="registration_code"
                            value="<?= e($formData['registration_code']) ?>"
                            placeholder="π.χ. MEMB2026 ή LIBR2026"
                            autocomplete="off"
                            required
                        >
                        <span class="field-hint">Παρέχεται από τη Διεύθυνση της Βιβλιοθήκης.</span>
                        <span class="field-error" id="registrationCodeError"><?= e($errors['registration_code'] ?? '') ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Ολοκλήρωση Εγγραφής</button>
            </form>

            <p class="auth-switch">
                Έχετε ήδη λογαριασμό; <a href="login.php">Συνδεθείτε εδώ</a>
            </p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
