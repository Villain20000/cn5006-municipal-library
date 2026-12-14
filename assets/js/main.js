/**
 * Κύριο Αρθρωτό Script Διεπαφής Χρήστη (UI Interactions)
 *
 * Διαχειρίζεται το responsive μενού κινητών συσκευών, το πλευρικό συρτάρι του
 * dashboard, την εμφάνιση/απόκρυψη κωδικών πρόσβασης και την προσβασιμότητα πληκτρολογίου.
 */

(function () {
  'use strict';

  /**
   * Αρχικοποιεί το responsive μενού πλοήγησης για κινητές συσκευές.
   *
   * @returns {void}
   */
  function initMobileNav() {
    var toggleBtn = document.getElementById('navToggle');
    var nav = document.getElementById('primaryNav');
    if (!toggleBtn || !nav) {
      return;
    }

    toggleBtn.addEventListener('click', function () {
      var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open');
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('is-open');
        toggleBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /**
   * Αρχικοποιεί το πλευρικό συρτάρι του dashboard για οθόνες κινητού και tablet.
   *
   * @returns {void}
   */
  function initDashboardSidebar() {
    var sidebar = document.getElementById('dashboardSidebar');
    var openBtn = document.getElementById('sidebarOpen');
    var closeBtn = document.getElementById('sidebarClose');
    var backdrop = document.getElementById('sidebarBackdrop');

    if (!sidebar || !openBtn) {
      return;
    }

    function openSidebar() {
      sidebar.classList.add('is-open');
      if (backdrop) backdrop.classList.add('is-open');
    }

    function closeSidebar() {
      sidebar.classList.remove('is-open');
      if (backdrop) backdrop.classList.remove('is-open');
    }

    openBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeSidebar();
      }
    });
  }

  /**
   * Συνδέει τα κουμπιά εμφάνισης/απόκρυψης κωδικού πρόσβασης στις φόρμες.
   *
   * @returns {void}
   */
  function initPasswordToggles() {
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var targetId = btn.getAttribute('data-target');
        var input = targetId ? document.getElementById(targetId) : null;
        if (!input) {
          return;
        }
        var isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.textContent = isPassword ? 'Απόκρυψη' : 'Εμφάνιση';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMobileNav();
    initDashboardSidebar();
    initPasswordToggles();
  });
})();
