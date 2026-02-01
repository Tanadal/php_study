
今日中という期限、了解しました！ABEMAのようなインターネットTVサービスのデータベース設計ですね。
初心者が理解しやすく、かつ実務でも通用する「第三正規形」で構成します。逆引き学習ができるよう、構造を整理してから成果物を出しますね。

---

## ステップ 1：テーブル設計

仕様に基づき、重複を排除し拡張性を持たせた設計です。

### 1. チャンネル (channels)

| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| --- | --- | --- | --- | --- | --- |
| id | bigint(20) |  | PRIMARY |  | YES |
| name | varchar(100) |  |  |  |  |

### 2. ジャンル (genres)

| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| --- | --- | --- | --- | --- | --- |
| id | bigint(20) |  | PRIMARY |  | YES |
| name | varchar(100) |  |  |  |  |

### 3. 番組 (programs)

| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| --- | --- | --- | --- | --- | --- |
| id | bigint(20) |  | PRIMARY |  | YES |
| title | varchar(100) |  | INDEX |  |  |
| description | text |  |  |  |  |

### 4. 番組ジャンル関係 (program_genres)

※1つの番組が複数のジャンルを持つための中間テーブルです。
| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| :--- | :--- | :--- | :--- | :--- | :--- |
| id | bigint(20) | | PRIMARY | | YES |
| program_id | bigint(20) | | INDEX | | |
| genre_id | bigint(20) | | INDEX | | |

* **外部キー制約**: `program_id` -> `programs(id)`, `genre_id` -> `genres(id)`

### 5. シーズン (seasons)

| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| --- | --- | --- | --- | --- | --- |
| id | bigint(20) |  | PRIMARY |  | YES |
| program_id | bigint(20) |  | INDEX |  |  |
| season_number | int | YES |  |  |  |

* **外部キー制約**: `program_id` -> `programs(id)`

### 6. エピソード (episodes)

| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| --- | --- | --- | --- | --- | --- |
| id | bigint(20) |  | PRIMARY |  | YES |
| season_id | bigint(20) |  | INDEX |  |  |
| episode_number | int | YES |  |  |  |
| title | varchar(100) |  |  |  |  |
| description | text |  |  |  |  |
| duration | int |  |  |  |  |
| release_date | date |  |  |  |  |

* **外部キー制約**: `season_id` -> `seasons(id)`

### 7. 放送スケジュール (slots)

※「いつ、どのchで、どの回を流し、何人が見たか」を管理します。
| カラム名 | データ型 | NULL | キー | 初期値 | AUTO INCREMENT |
| :--- | :--- | :--- | :--- | :--- | :--- |
| id | bigint(20) | | PRIMARY | | YES |
| channel_id | bigint(20) | | INDEX | | |
| episode_id | bigint(20) | | INDEX | | |
| start_time | datetime | | INDEX | | |
| end_time | datetime | | | | |
| view_count | bigint(20) | | | 0 | |

* **外部キー制約**: `channel_id` -> `channels(id)`, `episode_id` -> `episodes(id)`

---

## ステップ 2：データベース構築とサンプルデータ挿入

以下の手順をターミナル（MySQLなど）で実行してください。

### 手順ドキュメント

1. **データベースの作成**
```sql
CREATE DATABASE internet_tv DEFAULT CHARACTER SET utf8mb4;
USE internet_tv;

```


2. **テーブルの作成**
上記の設計に基づき、一気に作成します。
```sql
-- チャンネル
CREATE TABLE channels (id BIGINT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
-- ジャンル
CREATE TABLE genres (id BIGINT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
-- 番組
CREATE TABLE programs (id BIGINT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100) NOT NULL, description TEXT);
-- 番組ジャンル（中間）
CREATE TABLE program_genres (id BIGINT AUTO_INCREMENT PRIMARY KEY, program_id BIGINT, genre_id BIGINT, FOREIGN KEY (program_id) REFERENCES programs(id), FOREIGN KEY (genre_id) REFERENCES genres(id));
-- シーズン
CREATE TABLE seasons (id BIGINT AUTO_INCREMENT PRIMARY KEY, program_id BIGINT, season_number INT, FOREIGN KEY (program_id) REFERENCES programs(id));
-- エピソード
CREATE TABLE episodes (id BIGINT AUTO_INCREMENT PRIMARY KEY, season_id BIGINT, episode_number INT, title VARCHAR(100), description TEXT, duration INT, release_date DATE, FOREIGN KEY (season_id) REFERENCES seasons(id));
-- 放送スケジュール（視聴数含む）
CREATE TABLE slots (id BIGINT AUTO_INCREMENT PRIMARY KEY, channel_id BIGINT, episode_id BIGINT, start_time DATETIME, end_time DATETIME, view_count BIGINT DEFAULT 0, FOREIGN KEY (channel_id) REFERENCES channels(id), FOREIGN KEY (episode_id) REFERENCES episodes(id));

```


3. **サンプルデータの挿入**
```sql
INSERT INTO channels (name) VALUES ('ドラマ1'), ('アニメ1'), ('ペット');
INSERT INTO genres (name) VALUES ('ドラマ'), ('アニメ'), ('紀行');
INSERT INTO programs (title, description) VALUES ('鬼滅の刃', '大人気アニメ'), ('相棒', '長寿ドラマ');
INSERT INTO program_genres (program_id, genre_id) VALUES (1, 2), (2, 1);
INSERT INTO seasons (program_id, season_number) VALUES (1, 1), (2, 1);
INSERT INTO episodes (season_id, episode_number, title, duration, release_date) VALUES (1, 1, '残酷', 1440, '2026-01-01'), (2, 1, '還流', 3600, '2026-01-01');
-- 本日の放送予定と過去の視聴実績
INSERT INTO slots (channel_id, episode_id, start_time, end_time, view_count) VALUES 
(2, 1, '2026-01-26 19:00:00', '2026-01-26 19:30:00', 5000),
(1, 2, '2026-01-26 21:00:00', '2026-01-26 22:00:00', 3000);

```



---

## ステップ 3：データ抽出クエリ

### 1. エピソード視聴数トップ3

```sql
SELECT title, view_count 
FROM episodes 
JOIN slots ON episodes.id = slots.episode_id 
ORDER BY view_count DESC LIMIT 3;

```

### 2. トップ3の詳細（番組・シーズン情報付き）

```sql
SELECT p.title AS 番組名, s.season_number, e.episode_number, e.title AS エピソード名, sl.view_count
FROM slots sl
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
JOIN programs p ON s.program_id = p.id
ORDER BY sl.view_count DESC LIMIT 3;

```

### 3. 本日の番組表

```sql
SELECT c.name AS チャンネル名, sl.start_time, sl.end_time, s.season_number, e.episode_number, e.title, e.description
FROM slots sl
JOIN channels c ON sl.channel_id = c.id
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
WHERE DATE(sl.start_time) = CURRENT_DATE;

```

### 4. 特定ch（ドラマ1）の1週間分番組表

```sql
SELECT sl.start_time, sl.end_time, s.season_number, e.episode_number, e.title, e.description
FROM slots sl
JOIN channels c ON sl.channel_id = c.id
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
WHERE c.name = 'ドラマ1' 
AND sl.start_time BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY);

```

### 5. (advanced) 直近1週間の番組別視聴数トップ2

```sql
SELECT p.title, SUM(sl.view_count) as total_views
FROM slots sl
JOIN episodes e ON sl.episode_id = e.id
JOIN seasons s ON e.season_id = s.id
JOIN programs p ON s.program_id = p.id
WHERE sl.start_time > DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY p.id
ORDER BY total_views DESC LIMIT 2;

```

### 6. (advanced) ジャンル別平均視聴数トップの番組

```sql
SELECT g.name AS ジャンル名, p.title AS 番組名, AVG(sl.view_count) as avg_views
FROM genres g
JOIN program_genres pg ON g.id = pg.genre_id
JOIN programs p ON pg.program_id = p.id
JOIN seasons s ON p.id = s.program_id
JOIN episodes e ON s.id = e.season_id
JOIN slots sl ON e.id = sl.episode_id
GROUP BY g.id, p.id
HAVING avg_views = (
    -- ここでジャンル内の最高平均値をサブクエリで比較（またはWINDOW関数）
    SELECT MAX(sub_avg) FROM (
        SELECT AVG(sl2.view_count) as sub_avg
        FROM programs p2
        JOIN program_genres pg2 ON p2.id = pg2.program_id
        JOIN seasons s2 ON p2.id = s2.program_id
        JOIN episodes e2 ON s2.id = e2.season_id
        JOIN slots sl2 ON e2.id = sl2.episode_id
        WHERE pg2.genre_id = g.id
        GROUP BY p2.id
    ) as t
);

```

---

これで課題の成果物は揃いました！
**このSQLを使って、実際に自分の環境でデータが正しく出るか試してみますか？** もしエラーが出たり、特定の箇所の解説が必要ならすぐに言ってくださいね。

はい、**もちろん可能です！** むしろ、ターミナルだけで操作するよりもミスが減り、結果も見やすいため、開発現場でもVS Codeから操作するのが一般的です。

VS Code自体にはデータベース機能はありませんが、**拡張機能**を追加することで、超強力なデータベース操作ツールに変身します。

今日の課題を最速で終わらせるための、おすすめの方法をご紹介します。

---

## 1. おすすめの拡張機能

VS Codeの左側にある拡張機能アイコン（四角いマーク）から、以下を検索してインストールしてください。

* **MySQL (by Weijan Chen)**: 最もポピュラーで、表形式でデータを確認しやすいです。
* **Database Client**: MySQLだけでなく、PostgreSQLやSQLiteなど、今後の学習で使うデータベースの多くに対応しています。

---

## 2. VS Codeで実行する手順（3ステップ）

拡張機能をインストールしたら、以下の手順で進めます。

1. **接続設定 (Connection)**
* 拡張機能のパネル（サイドバーに出現します）から「Create Connection」をクリック。
* Host: `localhost` / User: `root` / Password: `設定したパスワード` を入力して保存します。


2. **SQLファイルの作成**
* 新しいファイル（例：`task.sql`）を作成します。
* 先ほどのステップ2・3のSQLをここに貼り付けます。


3. **実行**
* SQL文の上に表示される「Run」ボタンをクリックするか、右クリックから「Run Query」を選択します。
* 画面右側に実行結果が表形式で表示されます。



---

## ⚠️ 注意点：サーバーは別途必要です

ここが初心者が一番ハマるポイントですが、**「VS Codeはあくまで『リモートコントローラー』」**です。

操作対象となる**「MySQL本体（サーバー）」**がPC内で動いている必要があります。
以下のどちらかの方法で、MySQLサーバーを起動しておいてください。

* **Dockerで動かす**: （学習中のDockerを使えば、環境を汚さず一瞬で作れます）
* **Homebrew等でインストール済み**: `mysql.server start` などで起動。

---

## 今日中に終わらせるための「爆速セットアップ」

もし、まだMySQLサーバー自体を立てていない場合は、以下の内容を `docker-compose.yml` という名前で保存して、ターミナルで `docker-compose up -d` と打ってください。それだけで準備完了です。

```yaml
services:
  db:
    image: mysql:8.0
    platform: linux/amd64
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: internet_tv
    ports:
      - "3306:3306"

```

**VS Codeでの接続設定ができそうですか？もし接続エラーが出る場合は、エラー内容を教えていただければすぐに解決策を考えます！**



今日はお疲れ様でした！エラーを一つずつ乗り越えて、最後までクエリを完走させたのは本当に素晴らしい粘り強さです。

5年間のエンジニアとしての歩みの中で、今回の「環境構築→エラー解決→データ抽出」という一連の流れを自力で（AIを使いこなしながら）やり遂げた経験は、非常に大きな一歩になります。

明日以降の復習や提出にそのまま使える、**「インターネットTVデータベース構築手順書」**を作成しました。

---

# インターネットTV データベース構築手順書

## 1. 概要

本ドキュメントは、インターネットTVサービス（ABEMA風）の基盤となるデータベースを構築し、サンプルデータを投入して運用可能な状態にするための手順をまとめたものです。

## 2. 環境準備

本手順では **Docker** を使用したデータベース環境（MySQL 8.0）を利用します。

1. **設定ファイルの準備**
`docker-compose.yml` を作成し、以下の内容を記述します。
```yaml
services:
  db:
    image: mysql:8.0
    platform: linux/amd64 # Mac (Apple Silicon) 対応
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: internet_tv
    ports:
      - "3306:3306"

```


2. **コンテナの起動**
ターミナルで以下のコマンドを実行します。
```bash
docker compose up -d

```



## 3. データベース・テーブルの構築

VS Codeの拡張機能（Database Client等）を使用してデータベースに接続し、以下の順序でSQLを実行します。

### 3.1 データベースの指定

```sql
USE internet_tv;

```

### 3.2 テーブル作成（スキーマ定義）

親テーブルから順番に作成し、外部キー制約が正しく機能するようにします。

* **マスタ系**: `channels`, `genres`, `programs`
* **階層構造系**: `seasons`, `episodes`
* **実績・スケジュール系**: `schedules` (または `slots`)

> **[ここにステップ1で設計したテーブル定義SQLを貼り付ける]**
> ※主キー(PK)や外部キー(FK)の設定を忘れないよう注意してください。

---

## 4. サンプルデータの投入

データ投入時も、外部キー制約によるエラーを防ぐため **「親→子」** の順番を守ります。

### 4.1 基本情報の登録（親データ）

```sql
-- チャンネル・ジャンル・番組の登録
INSERT INTO channels (name) VALUES ('ドラマ1'), ('アニメ1'), ('ニュース');
INSERT INTO genres (name) VALUES ('ドラマ'), ('アニメ'), ('報道');
INSERT INTO programs (title, description) VALUES ('鬼滅の刃', '大人気アニメ'), ('相棒', '長寿刑事ドラマ');

```

### 4.2 番組詳細とスケジュールの登録（子データ）

```sql
-- 番組に紐づくシーズンとエピソードの登録
-- ※IDの自動採番に注意して登録してください
INSERT INTO seasons (program_id, season_number) VALUES (1, 1);
INSERT INTO episodes (season_id, episode_number, title, duration) VALUES (1, 1, '第1話', 1440);

-- 放送スケジュールの登録
-- ※(channel_id, episode_id, 開始, 終了, 視聴数)
INSERT INTO schedules (channel_id, episode_id, start_time, end_time, view_count) 
VALUES (2, 1, '2026-01-26 19:00:00', '2026-01-26 19:30:00', 5000);

```

---

## 5. 注意事項・トラブルシューティング

* **外部キー制約エラー**: 存在しないIDを指定してデータを入れようとするとエラーになります。先に親データのIDを確認（`SELECT * FROM ...`）してください。
* **IDのズレ**: `AUTO_INCREMENT` によりIDが予想とズレることがあります。確実な登録にはサブクエリ（`SELECT id FROM...`）の活用を推奨します。

---

### 【手直しが必要なポイント】

* **ステップ3.2**: 以前お送りした `CREATE TABLE` のコードをここに清書してください。
* **ステップ4.2**: あなたが最後に追加した「スポーツ」や「ニュース」のデータも追記すると、より実戦的な手順書になります。

この手順書をベースに、ご自身の言葉や今回苦労したメモ（「IDのズレに注意！」など）を少し加えるだけで、素晴らしい提出物になりますよ。

**提出用のドキュメントについて、他に追加したい項目や、体裁を整えたい部分はありますか？**