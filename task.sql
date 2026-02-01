-- Active: 1769423052437@@127.0.0.1@3306@internet_tv
CREATE DATABASE internet_tv DEFAULT CHARACTER SET utf8mb4;

USE internet_tv;
-- チャンネル
CREATE TABLE channels (id BIGINT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
--ジャンル
CREATE TABLE genres (id BIGINT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
--番組
CREATE TABLE programs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100) NOT NULL);
--番組ジャンル(中間)
CREATE TABLE program_genres (
    id BIGINT AUTO_INCREMENT PRIMARY KEY, program_id BIGINT, genre_id BIGINT, Foreign Key (program_id) REFERENCES programs(id), Foreign Key (genre_id) REFERENCES genres(id)
);
--シーズン
CREATE TABLE seasons (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,  program_id BIGINT, season_number INT, Foreign Key (program_id) REFERENCES programs(id));

 --エピソード
CREATE TABLE episodes (id  BIGINT AUTO_INCREMENT PRIMARY KEY,season_id BIGINT,episode_number INT NULL,title VARCHAR(100),description text,duration INT, release_date DATE,Foreign Key (season_id) REFERENCES seasons(id));

--放送スケジュール
CREATE TABLE schedules (id BIGINT AUTO_INCREMENT PRIMARY KEY, channel_id BIGINT, episode_id BIGINT, start_time DATETIME, end_time DATETIME,view_count BIGINT, Foreign Key (channel_id) REFERENCES channels(id), Foreign Key (episode_id) REFERENCES episodes(id));

INSERT INTO channels (name) VALUES ('ドラマ1'), ('アニメ1'), ('ペット');

INSERT INTO genres (name) VALUES ('ドラマ'), ('アニメ'), ('紀行');

INSERT INTO programs (title, description) VALUES ('鬼滅の刃', '大人気アニメ'), ('相棒', '長寿ドラマ');
INSERT INTO program_genres (program_id, genre_id) VALUES (1, 2), (2, 1);
INSERT INTO seasons (program_id, season_number) VALUES (1, 1), (2, 1);
INSERT INTO episodes (season_id, episode_number, title, duration, release_date) VALUES (1, 1, '残酷', 1440, '2026-01-01'), (2, 1, '還流', 3600, '2026-01-01');

INSERT INTO episodes (season_id, episode_number, title, duration, release_date) VALUES (3, 3, '箱根駅伝', , '2026-01-01'), (2, 1, '還流', 3600, '2026-01-01');

-- 本日の放送予定と過去の視聴実績
INSERT INTO schedules (channel_id, episode_id, start_time, end_time, view_count) VALUES 
(3, 3, '2026-01-05 06:00:00', '2026-01-05 10:30:00', 200000),
(4, 4, '2026-01-15 05:00:00', '2026-01-15 06:30:00', 100);
-- 1. チャンネルを追加 (ID 4を作る)
INSERT INTO channels (name) VALUES ('スポーツ'), ('ニュース');

-- 2. エピソードのための「親」であるシーズンを追加
-- (ここでは既存の番組 ID 1 に紐づくシーズン 2 と 3 を仮で作ります)
INSERT INTO seasons (program_id, season_number) VALUES (1, 2), (1, 3);

INSERT INTO episodes (season_id, episode_number, title, duration, release_date) VALUES 
(3, 1, '新春特番', 5400, '2026-01-05'),
(3, 2, 'ニュース速報', 3600, '2026-01-15');

INSERT INTO schedules (channel_id, episode_id, start_time, end_time, view_count) VALUES 
(3, 3, '2026-01-05 06:00:00', '2026-01-05 10:30:00', 200000);


SELECT id, title FROM episodes;
SELECT id, name FROM channels;

INSERT INTO schedules (channel_id, episode_id, start_time, end_time, view_count) 
VALUES 
(
  (SELECT id FROM channels WHERE name = 'スポーツ' LIMIT 1), 
  (SELECT id FROM episodes WHERE title = '新春特番' LIMIT 1), 
  '2026-01-05 06:00:00', '2026-01-05 10:30:00', 200000
),
(
  (SELECT id FROM channels WHERE name = 'ニュース' LIMIT 1), 
  (SELECT id FROM episodes WHERE title = 'ニュース速報' LIMIT 1), 
  '2026-01-15 05:00:00', '2026-01-15 06:30:00', 100
);

SELECT title, view_count 
FROM episodes 
JOIN schedules ON episodes.id = schedules.episode_id 
ORDER BY view_count DESC LIMIT 3;

SELECT p.title AS 番組名, s.season_number, e.episode_number, e.title AS エピソード名, sl.view_count
FROM schedules sl
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
JOIN programs p ON s.program_id = p.id
ORDER BY sl.view_count DESC LIMIT 3;


SELECT c.name AS チャンネル名, sl.start_time, sl.end_time, s.season_number, e.episode_number, e.title, e.description
FROM schedules sl
JOIN channels c ON sl.channel_id = c.id
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
WHERE DATE(sl.start_time) = CURRENT_DATE;

SELECT sl.start_time, sl.end_time, s.season_number, e.episode_number, e.title, e.description
FROM schedules sl
JOIN channels c ON sl.channel_id = c.id
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
WHERE c.name = 'ドラマ1' 
AND sl.start_time BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY);


SELECT p.title, SUM(sl.view_count) as total_views
FROM schedules sl
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
JOIN programs p ON s.program_id = p.id
WHERE sl.start_time > DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY p.id
ORDER BY total_views DESC LIMIT 2;

SELECT g.name AS ジャンル名, p.title AS 番組名, AVG(sl.view_count) as avg_views
FROM genres g
JOIN program_genres pg ON g.id = pg.genre_id
JOIN programs p ON pg.program_id = p.id
JOIN seasons s ON p.id = s.program_id
JOIN episodes e ON s.id = e.season_id
JOIN schedules sl ON e.id = sl.episode_id
GROUP BY g.id, p.id
HAVING avg_views = (
    -- ここでジャンル内の最高平均値をサブクエリで比較（またはWINDOW関数）
    SELECT MAX(sub_avg) FROM (
        SELECT AVG(sl2.view_count) as sub_avg
        FROM programs p2
        JOIN program_genres pg2 ON p2.id = pg2.program_id
        JOIN seasons s2 ON p2.id = s2.program_id
        JOIN episodes e2 ON s2.id = e2.season_id
        JOIN schedules sl2 ON e2.id = sl2.episode_id
        WHERE pg2.genre_id = g.id
        GROUP BY p2.id
    ) as t
);

WITH program_averages AS (
    SELECT 
        g.name AS genre_name, 
        p.title AS program_title, 
        AVG(sl.view_count) AS avg_views
    FROM genres g
    JOIN program_genres pg ON g.id = pg.genre_id
    JOIN programs p ON pg.program_id = p.id
    JOIN seasons s ON p.id = s.program_id
    JOIN episodes e ON s.id = e.season_id
    JOIN schedules sl ON e.id = sl.episode_id
    GROUP BY g.id, p.id
),
ranked_programs AS (
    SELECT 
        genre_name, 
        program_title, 
        avg_views,
        RANK() OVER (PARTITION BY genre_name ORDER BY avg_views DESC) as rnk
    FROM program_averages
)
SELECT 
    genre_name AS ジャンル名, 
    program_title AS 番組タイトル, 
    avg_views AS エピソード平均視聴数
FROM ranked_programs
WHERE rnk = 1;


