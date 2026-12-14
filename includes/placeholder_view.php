<?php
/**
 * Επαναχρησιμοποιήσιμη Προβολή Placeholder για Σελίδες του Α' Μέρους
 *
 * Εμφανίζει ομοιόμορφη κάρτα placeholder για τις σελίδες ρόλων των οποίων
 * η πλήρης λειτουργικότητα θα υλοποιηθεί στο Β' Μέρος της εργασίας.
 *
 * @package MunicipalLibrary\Includes
 */

declare(strict_types=1);

/**
 * Εμφανίζει μία τυποποιημένη κάρτα placeholder εντός του dashboard.
 *
 * @param string $title       Τίτλος ενότητας.
 * @param string $description Σύντομη περιγραφή της μελλοντικής λειτουργικότητας (Μέρος Β').
 * @param string $roleScope   Ονομασία ρόλου με δικαίωμα πρόσβασης.
 * @return void
 */
function renderPlaceholderPanel(string $title, string $description, string $roleScope): void
{
    ?>
    <section class="placeholder-panel">
        <span class="eyebrow">Μέρος Α' &bull; Placeholder Ενότητα</span>
        <h2><?= e($title) ?></h2>
        <p><?= e($description) ?></p>
        <div class="placeholder-meta">
            <span><strong>Επιτρεπόμενος Ρόλος:</strong> <?= e($roleScope) ?></span>
            <span><strong>Κατάσταση:</strong> Προγραμματισμένο για Μέρος Β'</span>
        </div>
        <a href="../dashboard.php" class="btn btn-primary btn-sm">&larr; Επιστροφή στο Dashboard</a>
    </section>
    <?php
}
