-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: 127.0.0.1
-- 生成日時: 2026-03-15 16:10:28
-- サーバのバージョン： 10.4.32-MariaDB
-- PHP のバージョン: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `casino_db`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `game_scores`
--

CREATE TABLE `game_scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_type` varchar(20) NOT NULL,
  `score` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `game_scores`
--

INSERT INTO `game_scores` (`id`, `user_id`, `game_type`, `score`, `updated_at`) VALUES
(1, 2, 'poker', 10300, '2026-03-15 12:31:27'),
(2, 2, 'blackjack', 80000, '2026-03-15 12:30:11'),
(3, 2, 'roulette', 40000, '2026-03-15 12:30:29'),
(7, 7, 'roulette', 200, '2026-03-15 12:33:09'),
(8, 7, 'poker', 18800, '2026-03-15 12:38:46'),
(19, 7, 'blackjack', 70000, '2026-03-15 12:39:34'),
(23, 8, 'blackjack', 5000, '2026-03-15 12:41:02'),
(26, 8, 'roulette', 2200, '2026-03-15 12:41:27'),
(28, 8, 'poker', 18300, '2026-03-15 12:45:47'),
(40, 9, 'poker', 79900, '2026-03-15 13:07:21'),
(69, 9, 'roulette', 60000, '2026-03-15 13:07:45'),
(70, 9, 'blackjack', 120000, '2026-03-15 13:08:42'),
(77, 10, 'blackjack', 20000, '2026-03-15 13:14:00'),
(78, 10, 'roulette', 20000, '2026-03-15 13:14:16'),
(79, 10, 'poker', 20200, '2026-03-15 13:14:32'),
(81, 11, 'poker', 80758800, '2026-03-15 13:49:27'),
(112, 11, 'roulette', 21400000, '2026-03-15 13:45:08'),
(113, 11, 'blackjack', 31000000, '2026-03-15 13:45:43'),
(177, 12, 'blackjack', 2000, '2026-03-15 13:52:15'),
(178, 12, 'roulette', 10000, '2026-03-15 13:52:35'),
(179, 12, 'poker', 13700, '2026-03-15 13:58:16'),
(207, 13, 'blackjack', 1000, '2026-03-15 13:59:45'),
(208, 13, 'roulette', 200, '2026-03-15 13:59:57'),
(209, 13, 'poker', 30700, '2026-03-15 14:04:05'),
(225, 14, 'blackjack', 3000, '2026-03-15 14:06:08'),
(227, 14, 'roulette', 2000, '2026-03-15 14:06:20'),
(228, 14, 'poker', 9500, '2026-03-15 14:06:36'),
(231, 15, 'blackjack', 2000, '2026-03-15 14:08:33'),
(232, 15, 'roulette', 2000, '2026-03-15 14:08:44'),
(233, 15, 'poker', 11000, '2026-03-15 14:10:00'),
(239, 16, 'blackjack', 4000, '2026-03-15 14:12:42'),
(242, 16, 'roulette', 2000, '2026-03-15 14:12:53'),
(243, 16, 'poker', 7300, '2026-03-15 14:16:02');

-- --------------------------------------------------------

--
-- テーブルの構造 `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `users`
--

INSERT INTO `users` (`id`, `last_name`, `first_name`, `user_name`, `email`, `password_hash`, `profile_image`, `created_at`) VALUES
(1, '田中', '太郎', 'タロウJAPAN', 'taro@example.com', '（ハッシュ化したパスワード）', NULL, '2026-03-13 10:01:09'),
(2, '田中', '太郎', '田中太郎', 'asdf@asdf', '$2y$10$RZivRQnKzIw27joP9h0yCOWCoLptmSH7h2D9HyeAGwSDJdBR1AqSm', 'user_2_1773372322.png', '2026-03-13 10:25:44'),
(3, '田中', '一郎', '田中一郎', 'tanaka@itiro', '$2y$10$ZfoXiQY41pjypSCW/HqIiOCMj5gY56VA7cky37fNnBB2SivLFsm8C', NULL, '2026-03-13 10:27:55'),
(4, 'Nick', 'Jaguar', 'NJ', 'nick@jaguar', '$2y$10$0yQM1RI9kpdKi4a8lEsSPOwv3pvddiqKuvNjv8LU3mdzCoasqtsBm', 'user_4_1773372338.jpg', '2026-03-13 11:59:08'),
(5, '山田', '太郎', '山田太郎', 'yamada@taro', '$2y$10$u9P/ve/ArVoeFHy8JrJepO9Q2Phnfo5CO1BvY7w5duKABHC5tRmTC', NULL, '2026-03-13 17:15:34'),
(7, '織田', '信近', 'のぶちん', 'p@p', '$2y$10$jS285Y2JHtK5jbb8EXfsW.IJIE1qoUSSYLIZsgaENxHcaaZD6JeWW', 'user_7_1773579161.jpg', '2026-03-15 21:32:40'),
(8, '桜井', 'さくら', 'さくら', 'sa@sa', '$2y$10$qbP/HFmz6JOA9Rd5vyHleutHpHIrh.S9rfX8O1hqSBXMDYk9290ky', 'user_8_1773578947.webp', '2026-03-15 21:40:32'),
(9, 'か', 'れ', 'カレー', 'ka@re', '$2y$10$jYlzHAtfeSkhmm/561vTneuBon5QM839karbEbXXA/v0RCfDllap.', 'user_9_1773580193.webp', '2026-03-15 21:55:24'),
(10, '野比', 'のび太', 'のび太', 'no@bi', '$2y$10$LjnJF8cczpuRx9eplzZ6H.mscLyvOHmzPy9Gyvc/I9TWRf0QFVo1S', NULL, '2026-03-15 22:13:26'),
(11, '山田', '花子', '花子さん', 'toire@gakkou', '$2y$10$lMxyCHh.mADjqF54vfFfQ.D0BX8agJTDlVVx2lZes5.1q.wIY5/ua', 'user_11_1773580648.webp', '2026-03-15 22:16:01'),
(12, 'かれ', 'んだー', 'カレンダー', 'kare@nda', '$2y$10$C8xnhEV1me5J5mcuPI7Nme5o9cSsx23dGyWS/2rTbTQ8KQrSnheky', 'user_12_1773582709.jpg', '2026-03-15 22:50:33'),
(13, '鈴木', 'すず', '鈴木すず', 'suzu@ki', '$2y$10$YvJV4oHaNWArCkKSfuR5LeS8FZ4ozLGt9GQA5f1jcRu/X6yI4i0m6', NULL, '2026-03-15 22:59:17'),
(14, '矢場沢', '矢場素', 'やばす', 'yaba@su', '$2y$10$lTuzoW1TIpVqWf579L5hKuYKIPyx5Y9rxifR5ANXmeX/nVq43/Pa2', NULL, '2026-03-15 23:05:20'),
(15, '高橋', 'とおる', 'トール', 'too@ru', '$2y$10$cfdgin3yuhymq1knHNTNFue3/mdfWlFxQreJFdNDt5UUDbMQ0Mkzm', 'user_15_1773583868.jpg', '2026-03-15 23:07:56'),
(16, '阿部', '礼二', 'アベレージ', 'abe@reiji', '$2y$10$V/m1p48MssD1c8Uwp4rX1.4oqYn8H0pdAfpCtM9cl30BscNtXGfC6', NULL, '2026-03-15 23:11:53');

-- --------------------------------------------------------

--
-- テーブルの構造 `wallets`
--

CREATE TABLE `wallets` (
  `user_id` bigint(20) NOT NULL,
  `current_pt` bigint(20) DEFAULT 10000,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `wallets`
--

INSERT INTO `wallets` (`user_id`, `current_pt`, `updated_at`) VALUES
(1, 7000, '2026-03-13 11:08:29'),
(2, 381000, '2026-03-15 21:31:27'),
(3, 45000, '2026-03-13 11:08:45'),
(4, 0, '2026-03-13 12:10:54'),
(5, 10000, '2026-03-13 17:15:34'),
(7, 36800, '2026-03-15 21:39:34'),
(8, 27200, '2026-03-15 21:45:47'),
(9, 52500, '2026-03-15 22:08:44'),
(10, 0, '2026-03-15 22:14:41'),
(11, 80908300, '2026-03-15 22:49:27'),
(12, 21200, '2026-03-15 22:58:16'),
(13, 38300, '2026-03-15 23:04:05'),
(14, 18500, '2026-03-15 23:06:36'),
(15, 20800, '2026-03-15 23:10:00'),
(16, 12700, '2026-03-15 23:16:02');

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `game_scores`
--
ALTER TABLE `game_scores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`game_type`);

--
-- テーブルのインデックス `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `email` (`email`);

--
-- テーブルのインデックス `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`user_id`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `game_scores`
--
ALTER TABLE `game_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- テーブルの AUTO_INCREMENT `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- ダンプしたテーブルの制約
--

--
-- テーブルの制約 `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
