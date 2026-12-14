-- ============================================================================
-- Εφαρμογή Δημοτικής Βιβλιοθήκης (CN5006 — Πλήρες Σχήμα Μέρους Α' & Β')
-- Συμβατό με MySQL 8.0+ και MariaDB 10.4+ (XAMPP / WAMP / Laragon)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `municipal_library`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `municipal_library`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. Πίνακας `roles` (Ρόλοι Χρηστών)
-- Αποθηκεύει τους διαθέσιμους ρόλους του συστήματος RBAC (member, librarian).
-- ----------------------------------------------------------------------------
CREATE TABLE `roles` (
  `role_id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(30) NOT NULL,
  `display_name` VARCHAR(60) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `uq_roles_role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Πίνακας `users` (Χρήστες)
-- Αποθηκεύει τα εγγεγραμμένα μέλη και τους βιβλιοθηκονόμους με hash κωδικούς.
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id` TINYINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_id` (`role_id`),
  CONSTRAINT `fk_users_role`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Πίνακας `books` (Βιβλία — Αντίτυπα)
-- Κάθε εγγραφή αντιστοιχεί σε ένα φυσικό αντίτυπο (μοναδικό copy_code).
-- Αντίτυπο με ενεργή κράτηση ή δανεισμό έχει κατάσταση 'reserved' ή 'loaned'
-- και δεν είναι διαθέσιμο για νέα κράτηση.
-- ----------------------------------------------------------------------------
CREATE TABLE `books` (
  `book_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `copy_code` VARCHAR(30) NOT NULL,
  `isbn` VARCHAR(20) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `publisher` VARCHAR(120) DEFAULT NULL,
  `publication_year` SMALLINT UNSIGNED DEFAULT NULL,
  `category` VARCHAR(80) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('available', 'reserved', 'loaned') NOT NULL DEFAULT 'available',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`book_id`),
  UNIQUE KEY `uq_books_copy_code` (`copy_code`),
  KEY `idx_books_isbn` (`isbn`),
  KEY `idx_books_category` (`category`),
  KEY `idx_books_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Πίνακας `reservations` (Κρατήσεις)
-- Καταγράφει τις κρατήσεις αντιτύπων βιβλίων από τα μέλη (χρήση στο Μέρος Β').
-- ----------------------------------------------------------------------------
CREATE TABLE `reservations` (
  `reservation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `book_id` INT UNSIGNED NOT NULL,
  `reserved_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME NOT NULL,
  `status` ENUM('active', 'fulfilled', 'cancelled', 'expired') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`reservation_id`),
  KEY `idx_reservations_user_status` (`user_id`, `status`),
  KEY `idx_reservations_book_status` (`book_id`, `status`),
  CONSTRAINT `fk_reservations_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_reservations_book`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Πίνακας `loans` (Δανεισμοί)
-- Καταγράφει τους φυσικούς δανεισμούς αντιτύπων που διεκπεραιώνει ο βιβλιοθηκονόμος.
-- ----------------------------------------------------------------------------
CREATE TABLE `loans` (
  `loan_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `book_id` INT UNSIGNED NOT NULL,
  `librarian_id` INT UNSIGNED NOT NULL,
  `reservation_id` INT UNSIGNED DEFAULT NULL,
  `loaned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `due_date` DATE NOT NULL,
  `returned_at` DATETIME DEFAULT NULL,
  `status` ENUM('active', 'returned', 'overdue') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`loan_id`),
  KEY `idx_loans_user_status` (`user_id`, `status`),
  KEY `idx_loans_book_status` (`book_id`, `status`),
  KEY `idx_loans_librarian` (`librarian_id`),
  KEY `idx_loans_reservation` (`reservation_id`),
  CONSTRAINT `fk_loans_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_loans_book`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_loans_librarian`
    FOREIGN KEY (`librarian_id`) REFERENCES `users` (`user_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT `fk_loans_reservation`
    FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Αρχικά Δεδομένα (Seed Data)
-- ============================================================================

INSERT INTO `roles` (`role_id`, `role_name`, `display_name`, `description`) VALUES
(1, 'member', 'Μέλος Βιβλιοθήκης', 'Εγγεγραμμένο μέλος με δυνατότητα αναζήτησης βιβλίων, κρατήσεων και παρακολούθησης δανεισμών.'),
(2, 'librarian', 'Βιβλιοθηκονόμος', 'Διαχειριστής βιβλιοθήκης με δικαιώματα διαχείρισης καταλόγου, κρατήσεων, δανεισμών και μελών.');

-- Δοκιμαστικοί λογαριασμοί (οι κωδικοί είναι αποθηκευμένοι σε μορφή bcrypt hash):
-- Μέλος:           member@library.gr     / Member2026!
-- Βιβλιοθηκονόμος: librarian@library.gr  / Librarian2026!
INSERT INTO `users` (`username`, `email`, `password_hash`, `role_id`) VALUES
('maria_member', 'member@library.gr', '$2y$10$Re1ahN5RRqE6A.2fP8nMPeBMXtbKXnxyPQ86G9bySTw6eMpre0IGi', 1),
('nikos_librarian', 'librarian@library.gr', '$2y$10$I9n3U9mQXwaWbeP99t1ppeDUkL49MUE.R9v567KrIyGZN3Y3BRTFu', 2);

-- Ενδεικτικά αντίτυπα βιβλίων (έτοιμα για τις λειτουργίες του Μέρους Β')
INSERT INTO `books` (`copy_code`, `isbn`, `title`, `author`, `publisher`, `publication_year`, `category`, `description`, `status`) VALUES
('BK-2026-0001', '978-960-03-4512-1', 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Εκδόσεις Καζαντζάκη', 2018, 'Ελληνική Λογοτεχνία', 'Κλασικό μυθιστόρημα της νεοελληνικής λογοτεχνίας (Αντίτυπο #1).', 'available'),
('BK-2026-0002', '978-960-03-4512-1', 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Εκδόσεις Καζαντζάκη', 2018, 'Ελληνική Λογοτεχνία', 'Κλασικό μυθιστόρημα της νεοελληνικής λογοτεχνίας (Αντίτυπο #2).', 'available'),
('BK-2026-0003', '978-960-16-8210-4', 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', 'Εκδόσεις Πατάκη', 2020, 'Ελληνική Λογοτεχνία', 'Εμβληματικό κοινωνικό μυθιστόρημα του Αλέξανδρου Παπαδιαμάντη.', 'available'),
('BK-2026-0004', '978-960-524-619-8', 'Clean Code: Εγχειρίδιο Καλού Προγραμματισμού', 'Robert C. Martin', 'Εκδόσεις Κλειδάριθμος', 2021, 'Πληροφορική', 'Πρακτικές αρχές για τη συγγραφή καθαρού και συντηρήσιμου κώδικα.', 'available'),
('BK-2026-0005', '978-960-05-1940-2', 'Ιστορία της Πόλης των Αθηνών', 'Συλλογικό Έργο', 'Εστία', 2019, 'Ιστορία', 'Αναδρομή στην αρχιτεκτονική και πολιτιστική εξέλιξη της Αθήνας.', 'available');
