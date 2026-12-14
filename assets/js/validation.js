/**
 * Μονάδα Ελέγχου Εγκυρότητας Φορμών στον Browser (Client-Side Validation)
 *
 * Εκτελεί άμεσο έλεγχο εγκυρότητας στις φόρμες εγγραφής και σύνδεσης πριν την
 * υποβολή, συμπληρώνοντας τον υποχρεωτικό έλεγχο στον server (PHP).
 */

(function () {
  'use strict';

  var EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var USERNAME_REGEX = /^[a-zA-Z0-9._-]{3,50}$/;

  /**
   * Εμφανίζει ή καθαρίζει το μήνυμα σφάλματος για ένα συγκεκριμένο πεδίο φόρμας.
   *
   * @param {HTMLElement|null} inputEl Το στοιχείο εισόδου (input ή select).
   * @param {string} errorId           Το ID του αντίστοιχου span σφάλματος.
   * @param {string} message           Κείμενο σφάλματος (κενό string για καθαρισμό).
   * @returns {boolean} Επιστρέφει true όταν είναι έγκυρο, αλλιώς false.
   */
  function setFieldState(inputEl, errorId, message) {
    if (!inputEl) {
      return true;
    }
    var group = inputEl.closest('.form-group');
    var errorEl = document.getElementById(errorId);

    if (message) {
      if (group) group.classList.add('has-error');
      if (errorEl) errorEl.textContent = message;
      inputEl.setAttribute('aria-invalid', 'true');
      return false;
    }

    if (group) group.classList.remove('has-error');
    if (errorEl) errorEl.textContent = '';
    inputEl.removeAttribute('aria-invalid');
    return true;
  }

  /**
   * Ελέγχει όλα τα πεδία της φόρμας εγγραφής χρήστη.
   *
   * @param {HTMLFormElement} form Το στοιχείο της φόρμας εγγραφής.
   * @returns {boolean} Επιστρέφει true αν όλα τα πεδία είναι έγκυρα, αλλιώς false.
   */
  function validateRegisterForm(form) {
    var username = form.querySelector('#username');
    var email = form.querySelector('#email');
    var password = form.querySelector('#password');
    var confirmPassword = form.querySelector('#confirm_password');
    var role = form.querySelector('#role_id');
    var regCode = form.querySelector('#registration_code');

    var isValid = true;

    // Έλεγχος Username
    var uVal = username.value.trim();
    if (!uVal) {
      isValid = setFieldState(username, 'usernameError', 'Το Username είναι υποχρεωτικό.') && isValid;
    } else if (!USERNAME_REGEX.test(uVal)) {
      isValid = setFieldState(username, 'usernameError', '3–50 λατινικοί χαρακτήρες, αριθμοί ή ., _, -.') && isValid;
    } else {
      setFieldState(username, 'usernameError', '');
    }

    // Έλεγχος Email
    var eVal = email.value.trim();
    if (!eVal) {
      isValid = setFieldState(email, 'emailError', 'Η διεύθυνση Email είναι υποχρεωτική.') && isValid;
    } else if (!EMAIL_REGEX.test(eVal)) {
      isValid = setFieldState(email, 'emailError', 'Εισάγετε μια έγκυρη διεύθυνση Email.') && isValid;
    } else {
      setFieldState(email, 'emailError', '');
    }

    // Έλεγχος Κωδικού Πρόσβασης
    var pVal = password.value;
    if (!pVal) {
      isValid = setFieldState(password, 'passwordError', 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.') && isValid;
    } else if (pVal.length < 8 || !/[A-Za-z]/.test(pVal) || !/[0-9]/.test(pVal)) {
      isValid = setFieldState(password, 'passwordError', 'Τουλάχιστον 8 χαρακτήρες με γράμματα και αριθμούς.') && isValid;
    } else {
      setFieldState(password, 'passwordError', '');
    }

    // Έλεγχος Επιβεβαίωσης Κωδικού
    if (!confirmPassword.value) {
      isValid = setFieldState(confirmPassword, 'confirmPasswordError', 'Επιβεβαιώστε τον κωδικό πρόσβασης.') && isValid;
    } else if (confirmPassword.value !== pVal) {
      isValid = setFieldState(confirmPassword, 'confirmPasswordError', 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.') && isValid;
    } else {
      setFieldState(confirmPassword, 'confirmPasswordError', '');
    }

    // Έλεγχος Επιλογής Ρόλου
    if (!role.value) {
      isValid = setFieldState(role, 'roleError', 'Επιλέξτε ρόλο χρήστη.') && isValid;
    } else {
      setFieldState(role, 'roleError', '');
    }

    // Έλεγχος Ειδικού Κωδικού Εγγραφής
    var codeVal = regCode.value.trim();
    if (!codeVal) {
      isValid = setFieldState(regCode, 'registrationCodeError', 'Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.') && isValid;
    } else if (codeVal.length < 4) {
      isValid = setFieldState(regCode, 'registrationCodeError', 'Εισάγετε έγκυρο κωδικό εγγραφής.') && isValid;
    } else {
      setFieldState(regCode, 'registrationCodeError', '');
    }

    return isValid;
  }

  /**
   * Ελέγχει τα πεδία της φόρμας σύνδεσης χρήστη.
   *
   * @param {HTMLFormElement} form Το στοιχείο της φόρμας σύνδεσης.
   * @returns {boolean} Επιστρέφει true αν είναι έγκυρη, αλλιώς false.
   */
  function validateLoginForm(form) {
    var email = form.querySelector('#login_email');
    var password = form.querySelector('#login_password');
    var isValid = true;

    var eVal = email.value.trim();
    if (!eVal) {
      isValid = setFieldState(email, 'loginEmailError', 'Η διεύθυνση Email είναι υποχρεωτική.') && isValid;
    } else if (!EMAIL_REGEX.test(eVal)) {
      isValid = setFieldState(email, 'loginEmailError', 'Εισάγετε μια έγκυρη διεύθυνση Email.') && isValid;
    } else {
      setFieldState(email, 'loginEmailError', '');
    }

    if (!password.value) {
      isValid = setFieldState(password, 'loginPasswordError', 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.') && isValid;
    } else {
      setFieldState(password, 'loginPasswordError', '');
    }

    return isValid;
  }

  /**
   * Συνδέει τους ακροατές υποβολής (submit) στις φόρμες εγγραφής και σύνδεσης.
   *
   * @returns {void}
   */
  function initFormValidation() {
    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
      registerForm.addEventListener('submit', function (event) {
        if (!validateRegisterForm(registerForm)) {
          event.preventDefault();
        }
      });
    }

    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
      loginForm.addEventListener('submit', function (event) {
        if (!validateLoginForm(loginForm)) {
          event.preventDefault();
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', initFormValidation);
})();
