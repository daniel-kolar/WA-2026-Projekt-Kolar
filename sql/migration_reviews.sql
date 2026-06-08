-- TabStock — migrace pro recenze kytar.
-- Spusť POUZE pokud už máš naimportované původní schema (chceš zachovat data).
-- Pokud děláš čistý import přes schema.sql, tahle migrace už je v něm
-- obsažená a tenhle soubor spouštět nemusíš.
--
-- Pozn.: rozsah 1-10 pro `rating` je vynucený v PHP (GuitarsController::review).
-- CHECK constraint byl odstraněn kvůli false-positive parseru phpMyAdmin.

USE `music_app`;

-- DROP IF EXISTS pro případ, že předchozí pokus o migraci nechal částečný stav.
DROP TABLE IF EXISTS `guitar_reviews`;

CREATE TABLE `guitar_reviews` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `guitar_id`  INT UNSIGNED NOT NULL,
    `rating`     TINYINT UNSIGNED NOT NULL,
    `content`    TEXT NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_user_guitar` (`user_id`, `guitar_id`),
    KEY `idx_reviews_guitar` (`guitar_id`),
    KEY `idx_reviews_user`   (`user_id`),
    CONSTRAINT `fk_reviews_user`
        FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)   ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_guitar`
        FOREIGN KEY (`guitar_id`) REFERENCES `guitars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;
