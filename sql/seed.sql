-- TabStock — seed data
-- Demo account:  username = demo  /  password = demo1234
--
-- IMPORTANT: run schema.sql FIRST. That file does DROP TABLE + CREATE TABLE,
-- so right after importing it the tables are already empty -- no clean-up
-- step is needed here. Before importing this file, click "music_app" in the
-- left panel of phpMyAdmin so the active database is correct.

USE `music_app`;

-- ---------------------------------------------------------------
-- Users
--   demo  / demo1234   — běžný uživatel
--   admin / admin1234  — administrátor (může mazat / upravovat cokoli)
-- ---------------------------------------------------------------
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`) VALUES
    (1, 'demo',  'demo@musicapp.cz',
     '$2y$10$cD4PhmLOyq0nT7awt0TYdefxQApf8vGhyVLjY3gR82uxGymTqmIB6', 'user'),
    (2, 'admin', 'admin@tabstock.cz',
     '$2y$10$6RXxUMvmdGcH5bYlLN3ameAC76enHXG61kgOD2tmB0iCiti5EOAYq', 'admin');

-- ---------------------------------------------------------------
-- Guitars
-- ---------------------------------------------------------------
INSERT INTO `guitars` (`user_id`, `brand`, `model`, `type`, `year`, `color`, `description`, `image_path`) VALUES
    (1, 'Fender',  'Telecaster Player',  'electric',  2021, 'Butterscotch Blonde',
     'Klasická elektrická kytara s jasným zvukem a single-coil snímači. Skvělá na country, blues i rock.',
     NULL),
    (1, 'Martin',  'D-28',               'acoustic',  2019, 'Natural',
     'Legendární dreadnought s mohutným tónem. Vrchní deska ze smrku Sitka, luby a záda z palisandru.',
     NULL),
    (1, 'Yamaha',  'C40 II',             'classical', 2020, 'Natural',
     'Studentská klasická kytara s nylonovými strunami. Ideální pro začátečníky a hru flamenca.',
     NULL);

-- ---------------------------------------------------------------
-- Tabs (public domain / traditional songs)
-- ---------------------------------------------------------------
INSERT INTO `tabs` (`user_id`, `song_title`, `artist`, `tuning`, `capo`, `difficulty`, `content`) VALUES
    (1, 'Greensleeves', 'Tradicionál', 'Standard E', 0, 'beginner',
'Verse:
e|--------------------|--------------------|
B|--------------------|--------------------|
G|--0-----------------|--0-----------------|
D|-----2-----0--------|-----2-----0--------|
A|--------3-----2--0--|--------3-----2--0--|
E|--------------------|--------------------|

(Tradicionál, public domain.)'),
    (1, 'House of the Rising Sun', 'Tradicionál', 'Standard E', 0, 'intermediate',
'Intro (arpeggio Am — C — D — F):
e|--0-----0-----2-----1-----|
B|----1-----1-----3-----1---|
G|------2-----0-----2-----2-|
D|--2-----2-----0-----3-----|
A|--0---------------------- |
E|--------------------------|

Akordy: Am  C  D  F  Am  C  E  E
"There is a house in New Orleans..."'),
    (1, 'Scarborough Fair', 'Tradicionál', 'Standard E', 2, 'beginner',
'Capo 2. lad. Akordy: Am  G  Am  Em  Am  C  D  Am
Tempo volné, 3/4.
"Are you going to Scarborough Fair?"');

-- ---------------------------------------------------------------
-- Posts (blog about concerts / music events)
-- ---------------------------------------------------------------
INSERT INTO `posts` (`user_id`, `title`, `content`, `event_date`, `location`) VALUES
    (1, 'Koncert Foo Fighters v O2 areně',
     'Včerejší koncert byl něco neskutečného. Dave Grohl odehrál přes dvě hodiny v plném nasazení.\nNejlepší momenty: "Everlong" v akustické verzi a finální "The Pretender".',
     '2026-04-12', 'Praha, O2 arena'),
    (1, 'Jazz Open Ostrava 2026 — první dojmy',
     'Festival začal silně. Pavel Wlosok Trio na hlavním pódiu, později jam session v klubu Parník.\nDoporučuji každému, kdo má rád akustický jazz.',
     '2026-05-03', 'Ostrava, klub Parník'),
    (1, 'Recenze: nový alb Tash Sultana',
     'Loop pedály na maximum. Album má hutný zvuk a několik tracků, které musíš slyšet naživo.',
     NULL, NULL);

-- ---------------------------------------------------------------
-- Comments
-- ---------------------------------------------------------------
INSERT INTO `comments` (`user_id`, `post_id`, `content`) VALUES
    (1, 1, 'Souhlasím, "Everlong" byl vrchol večera.'),
    (1, 1, 'Mě nejvíc dostala bicí sekce — Taylor Hawkins tribute byl emotivní.'),
    (1, 2, 'Parník je super klub, akustika tam sedí jazzu jak ulité.');
