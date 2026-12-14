<?php
/**
 * Πρότυπο Υποσέλιδου Δημόσιων Σελίδων & Σελίδων Αυθεντικοποίησης
 *
 * Φορτώνει εξωτερικές βιβλιοθήκες JavaScript (Leaflet.js όταν απαιτείται) και τα τοπικά scripts.
 *
 * @package MunicipalLibrary\Includes
 */

declare(strict_types=1);

$loadLeaflet    = $loadLeaflet ?? false;
$loadValidation = $loadValidation ?? false;
?>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <h3><?= e(APP_NAME) ?></h3>
                <p>Ανοιχτή πρόσβαση στη γνώση, τον πολιτισμό και τη δια βίου μάθηση για όλους τους πολίτες και τα εγγεγραμμένα μέλη.</p>
            </div>
            <div class="footer-col">
                <h4>Επικοινωνία</h4>
                <ul>
                    <li>Δομοκού 2, Σταθμός Λαρίσης, 104 40 Αθήνα</li>
                    <li>Τηλ: 210 884 6009 &ndash; 6011</li>
                    <li>Email: info@municipal-library.gr</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Ωράριο Λειτουργίας</h4>
                <ul>
                    <li>Δευτέρα &ndash; Παρασκευή: 09:00 &ndash; 20:00</li>
                    <li>Σάββατο: 09:00 &ndash; 14:00</li>
                    <li>Κυριακή &amp; Αργίες: Κλειστά</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Όλα τα δικαιώματα διατηρούνται.</p>
                <p class="footer-note">CN5006 &bull; Web &amp; Mobile Applications Development (Μέρος Α')</p>
            </div>
        </div>
    </footer>

    <?php if ($loadLeaflet): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="assets/js/map.js"></script>
    <?php endif; ?>
    <?php if ($loadValidation): ?>
    <script src="assets/js/validation.js"></script>
    <?php endif; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
