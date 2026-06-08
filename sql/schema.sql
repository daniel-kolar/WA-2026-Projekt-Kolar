-- TabStock — database schema
-- MySQL 8 / MariaDB 10.4+ (XAMPP). Run this first, then seed.sql.

CREATE DATABASE IF NOT EXISTS `music_app`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_czech_ci;

USE `music_app`;

-- Drop in reverse FK order so re-imports are clean.
DROP TABLE IF EXISTS `guitar_reviews`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `tabs`;
DROP TABLE IF EXISTS `guitars`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(50)  NOT NULL,
    `email`         VARCHAR(190) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role`          ENUM('user','admin') NOT NULL DEFAULT 'user',
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_users_username` (`username`),
    UNIQUE KEY `uniq_users_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

CREATE TABLE `guitars` (
    `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED  NOT NULL,
    `brand`       VARCHAR(100)  NOT NULL,
    `model`       VARCHAR(100)  NOT NULL,
    `type`        ENUM('acoustic','electric','classical','bass') NOT NULL,
    `year`        SMALLINT UNSIGNED NULL,
    `color`       VARCHAR(50)   NOT NULL DEFAULT '',
    `description` TEXT          NULL,
    `image_path`  VARCHAR(255)  NULL,
    `created_at`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_guitars_user` (`user_id`),
    CONSTRAINT `fk_guitars_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

CREATE TABLE `tabs` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `song_title` VARCHAR(150) NOT NULL,
    `artist`     VARCHAR(150) NOT NULL,
    `tuning`     VARCHAR(50)  NOT NULL DEFAULT 'Standard E',
    `capo`       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `difficulty` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
    `content`    LONGTEXT     NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_tabs_user` (`user_id`),
    CONSTRAINT `fk_tabs_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

CREATE TABLE `posts` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `title`      VARCHAR(200) NOT NULL,
    `content`    LONGTEXT     NOT NULL,
    `event_date` DATE         NULL,
    `location`   VARCHAR(150) NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_posts_user` (`user_id`),
    KEY `idx_posts_created_at` (`created_at`),
    CONSTRAINT `fk_posts_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

CREATE TABLE `comments` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `post_id`    INT UNSIGNED NOT NULL,
    `content`    TEXT         NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_comments_post` (`post_id`),
    KEY `idx_comments_user` (`user_id`),
    CONSTRAINT `fk_comments_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_comments_post`
        FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

-- Pozn.: rozsah 1-10 pro `rating` je vynucený v PHP (GuitarsController::review).
-- CHECK constraint byl odstraněn kvůli false-positive parseru phpMyAdmin.
CREATE TABLE `guitar_reviews` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `guitar_id`  INT UNSIGNED NOT NULL,
    `rating`     TINYINT UNSIGNED NOT NULL,
    `content`    TEXT         NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_user_guitar` (`user_id`, `guitar_id`),
    KEY `idx_reviews_guitar` (`guitar_id`),
    KEY `idx_reviews_user`   (`user_id`),
    CONSTRAINT `fk_reviews_user`
        FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)   ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_guitar`
        FOREIGN KEY (`guitar_id`) REFERENCES `guitars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;
