<?php
/**
 * Σελίδα Σύνδεσης Χρήστη
 *
 * Επαληθεύει τα στοιχεία εισόδου (email και password), δημιουργεί ενεργό
 * PHP session με user_id, username και role_id και μεταφέρει τον χρήστη στο dashboard.php.
 *
 * @package MunicipalLibrary
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Validator.php';
require_once __DIR__ . '/classes/Auth.php';

if (Auth::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors   = [];
$feedback = getFlash();
$emailVal = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailVal = trim((string) ($_POST['email'] ?? ''));

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $feedback = ['type' => 'error', 'message' => 'Μη έγκυρο αίτημα ασφαλείας (CSRF). Δοκιμάστε ξανά.'];
    } else {
        try {
            $auth   = new Auth(Database::getConnection());
            $result = $auth->login($_POST);

            if ($result['success']) {
                header('Location: dashboard.php');
                exit;
            }

            $errors   = $result['errors'];
            $feedback = ['type' => 'error', 'message' => $result['message']];
        } catch (RuntimeException $ex) {
            $feedback = ['type' => 'error', 'message' => $ex->getMessage()];
        }
    }
}

$pageTitle      = 'Σύνδεση Χρήστη — ' . APP_SHORT_NAME;
$activeNav      = 'login';
$loadValidation = true;

require_once __DIR__ . '/includes/header.php';
?>

<main class="auth-main">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <span class="eyebrow">Πρόσβαση Πλατφόρμας</span>
                <h1>Σύνδεση Χρήστη</h1>
                <p>Εισάγετε το email και τον κωδικό πρόσβασής σας για να μεταβείτε στο dashboard.</p>
            </div>

            <?php if ($feedback !== null): ?>
                <div class="alert alert-<?= e($feedback['type']) ?>" role="alert">
                    <?= e($feedback['message']) ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" class="auth-form" method="POST" action="login.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <label for="login_email">Email <span class="req">*</span></label>
                    <input
                        type="email"
                        id="login_email"
                        name="email"
                        value="<?= e($emailVal) ?>"
                        placeholder="name@example.gr"
                        autocomplete="email"
                        required
                    >
                    <span class="field-error" id="loginEmailError"><?= e($errors['email'] ?? '') ?></span>
                </div>

                <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
                    <label for="login_password">Κωδικός Πρόσβασης <span class="req">*</span></label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="login_password"
                            name="password"
                            placeholder="Εισάγετε τον κωδικό σας"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" data-target="login_password" aria-label="Εμφάνιση κωδικού">Εμφάνιση</button>
                    </div>
                    <span class="field-error" id="loginPasswordError"><?= e($errors['password'] ?? '') ?></span>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Σύνδεση</button>
            </form>

            <p class="auth-switch">
                Δεν έχετε λογαριασμό; <a href="register.php">Κάντε εγγραφή εδώ</a>
            </p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
