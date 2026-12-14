<?php
/**
 * Δημόσια Αρχική Σελίδα — Εφαρμογή Δημοτικής Βιβλιοθήκης
 *
 * Παρουσιάζει πληροφορίες για τη βιβλιοθήκη, φωτογραφικό υλικό, υπηρεσίες,
 * ωράριο λειτουργίας, διαδραστικό χάρτη Leaflet.js με marker τοποθεσίας
 * και συνδέσμους για σύνδεση και εγγραφή χρηστών.
 *
 * @package MunicipalLibrary
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Auth.php';

$pageTitle   = APP_NAME . ' — Δημόσια Πύλη';
$activeNav   = 'home';
$loadLeaflet = true;
$flash       = getFlash();

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <?php if ($flash !== null): ?>
        <div class="container flash-container">
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                <?= e($flash['message']) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Ενότητα Εισαγωγής (Hero) -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Ανοιχτή Γνώση &bull; Πολιτισμός &bull; Κοινότητα</span>
                <h1>Καλώς ήρθατε στη <?= e(APP_NAME) ?></h1>
                <p class="hero-lead">
                    Ανακαλύψτε πάνω από 65.000 τίτλους ελληνικής και παγκόσμιας λογοτεχνίας,
                    επιστημονικά συγγράμματα, σύγχρονα αναγνωστήρια και ψηφιακές υπηρεσίες
                    κρατήσεων και δανεισμού για όλα τα μέλη του Δήμου.
                </p>
                <div class="hero-actions">
                    <?php if (Auth::isLoggedIn()): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-lg">Μετάβαση στο Dashboard</a>
                        <a href="#location" class="btn btn-outline btn-lg">Τοποθεσία &amp; Χάρτης</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg">Εγγραφή Μέλους</a>
                        <a href="login.php" class="btn btn-outline btn-lg">Σύνδεση Χρήστη</a>
                    <?php endif; ?>
                </div>
                <div class="hero-stats" aria-label="Στατιστικά Βιβλιοθήκης">
                    <div class="stat-item">
                        <strong>65.000+</strong>
                        <span>Τόμοι &amp; Αντίτυπα</span>
                    </div>
                    <div class="stat-item">
                        <strong>12.400</strong>
                        <span>Ενεργά Μέλη</span>
                    </div>
                    <div class="stat-item">
                        <strong>180</strong>
                        <span>Θέσεις Μελέτης</span>
                    </div>
                </div>
            </div>

            <div class="hero-media">
                <figure class="hero-figure">
                    <img src="pictures/hero-library.jpg" alt="Κεντρική αίθουσα της Δημοτικής Βιβλιοθήκης Αθηνών με ξύλινες βιβλιοθήκες και αναγνωστήριο" width="1344" height="756">
                </figure>
            </div>
        </div>
    </section>

    <!-- Ενότητα Πληροφοριών & Φωτογραφιών -->
    <section class="section section-alt" id="about">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Η Βιβλιοθήκη μας</span>
                <h2>Ένας ζωντανός χώρος μελέτης και πολιτισμού στο κέντρο της πόλης</h2>
                <p>
                    Η Δημοτική Βιβλιοθήκη προσφέρει ελεύθερη πρόσβαση σε έντυπες και ψηφιακές συλλογές,
                    ήσυχους χώρους μελέτης με δωρεάν Wi-Fi, καθώς και ειδικά διαμορφωμένο παιδικό τμήμα.
                </p>
            </div>

            <div class="gallery-grid">
                <article class="feature-card">
                    <div class="feature-image">
                        <img src="pictures/reading-room.jpg" alt="Φωτεινό αναγνωστήριο με ξύλινα τραπέζια μελέτης και λάμπες" width="1000" height="750" loading="lazy">
                    </div>
                    <div class="feature-body">
                        <h3>Κεντρικό Αναγνωστήριο &amp; Χώρος Μελέτης</h3>
                        <p>
                            Ευρύχωρα τραπέζια μελέτης με ατομικό φωτισμό, πρίζες φόρτισης και ταχύτατο
                            ασύρματο δίκτυο για φοιτητές, ερευνητές και αναγνώστες κάθε ηλικίας.
                        </p>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="feature-image">
                        <img src="pictures/book-collection.jpg" alt="Συλλογή βιβλίων λογοτεχνίας και παιδική γωνιά ανάγνωσης" width="1000" height="750" loading="lazy">
                    </div>
                    <div class="feature-body">
                        <h3>Πλούσιες Συλλογές &amp; Παιδικό Τμήμα</h3>
                        <p>
                            Δανειστική συλλογή με σύγχρονη και κλασική λογοτεχνία, ιστορικά αρχεία,
                            τεχνολογικά εγχειρίδια και μια φιλόξενη παιδική γωνιά φιλαναγνωσίας.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Ενότητα Ψηφιακών Υπηρεσιών -->
    <section class="section" id="services">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Ψηφιακές Υπηρεσίες</span>
                <h2>Τι προσφέρει η ηλεκτρονική πλατφόρμα</h2>
            </div>

            <div class="services-grid">
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">01</div>
                    <h3>Ηλεκτρονικός Κατάλογος</h3>
                    <p>Άμεση αναζήτηση διαθεσιμότητας ανά αντίτυπο βιβλίου, συγγραφέα, κατηγορία ή ISBN.</p>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">02</div>
                    <h3>Κρατήσεις Αντιτύπων</h3>
                    <p>Τα εγγεγραμμένα μέλη μπορούν να δεσμεύουν διαθέσιμα αντίτυπα ηλεκτρονικά πριν την επίσκεψή τους.</p>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">03</div>
                    <h3>Διαχείριση Δανεισμών</h3>
                    <p>Πλήρης παρακολούθηση ενεργών δανεισμών, ημερομηνιών επιστροφής και ιστορικού από μέλη και βιβλιοθηκονόμους.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Ενότητα Τοποθεσίας & Διαδραστικού Χάρτη Leaflet.js -->
    <section class="section section-alt" id="location">
        <div class="container">
            <div class="location-grid">
                <div class="location-info">
                    <span class="eyebrow">Επισκεφθείτε μας</span>
                    <h2>Τοποθεσία &amp; Πρόσβαση</h2>
                    <p>
                        Βρισκόμαστε σε κομβικό σημείο στο κέντρο της Αθήνας, δίπλα στον Σταθμό Μετρό
                        «Σταθμός Λαρίσης» (Γραμμή 2), με πλήρη προσβασιμότητα για ΑμεΑ.
                    </p>

                    <dl class="info-list">
                        <div>
                            <dt>Διεύθυνση</dt>
                            <dd>Δομοκού 2, Σταθμός Λαρίσης, 104 40 Αθήνα</dd>
                        </div>
                        <div>
                            <dt>Τηλέφωνο</dt>
                            <dd>210 884 6009 &ndash; 6011</dd>
                        </div>
                        <div>
                            <dt>Ωράριο</dt>
                            <dd>Δευ &ndash; Παρ: 09:00 &ndash; 20:00 | Σάβ: 09:00 &ndash; 14:00</dd>
                        </div>
                        <div>
                            <dt>Κωδικός Εγγραφής</dt>
                            <dd>Παρέχεται από τη Διεύθυνση της Βιβλιοθήκης για νέα μέλη και προσωπικό.</dd>
                        </div>
                    </dl>
                </div>

                <div class="map-wrapper">
                    <div id="libraryMap" class="library-map" aria-label="Διαδραστικός χάρτης τοποθεσίας Δημοτικής Βιβλιοθήκης"></div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
