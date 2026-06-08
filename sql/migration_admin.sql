-- TabStock — migrace pro role uživatelů a admin účet.
-- Spusť POUZE pokud už máš naimportované původní schema (chceš zachovat data).
-- Pokud děláš čistý import přes schema.sql + seed.sql, tahle migrace už je
-- v tom obsažená a tenhle soubor spouštět nemusíš.

USE `music_app`;

-- 1) Přidej role sloupec; defaultně 'user' pro všechny stávající záznamy.
ALTER TABLE `users`
    ADD COLUMN `role` ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER `password_hash`;

-- 2) Vytvoř admin účet (heslo: admin1234).
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
    ('admin', 'admin@tabstock.cz',
     '$2y$10$6RXxUMvmdGcH5bYlLN3ameAC76enHXG61kgOD2tmB0iCiti5EOAYq', 'admin');
