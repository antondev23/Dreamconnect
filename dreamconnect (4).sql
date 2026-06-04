-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-05-2025 a las 21:23:18
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dreamconnect`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) NOT NULL,
  `user1_id` bigint(20) NOT NULL,
  `user2_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `chats`
--

INSERT INTO `chats` (`id`, `user1_id`, `user2_id`, `created_at`) VALUES
(1, 1, 4, '2025-05-12 14:12:35'),
(2, 6, 1, '2025-05-15 18:25:16'),
(3, 7, 2, '2025-05-15 22:33:25'),
(4, 1, 7, '2025-05-17 10:48:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) NOT NULL,
  `post_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 5, 1, 'hola prueba', '2025-04-07 13:30:44'),
(2, 5, 1, 'hola prueba', '2025-04-07 13:36:50'),
(3, 5, 1, 'hola prueba', '2025-04-07 13:36:57'),
(4, 5, 1, 'test\r\n', '2025-04-07 13:37:14'),
(5, 5, 1, 'test\r\n', '2025-04-07 13:39:03'),
(6, 3, 1, 'hola ', '2025-04-07 13:39:32'),
(7, 2, 1, 'hola', '2025-04-08 14:19:38'),
(8, 5, 1, 'hola', '2025-04-24 13:50:48'),
(9, 2, 3, 'hola\r\n', '2025-04-24 20:17:44'),
(10, 5, 6, 'hola', '2025-05-15 17:55:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `followers`
--

CREATE TABLE `followers` (
  `id` bigint(20) NOT NULL,
  `follower_id` bigint(20) NOT NULL,
  `following_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `followers`
--

INSERT INTO `followers` (`id`, `follower_id`, `following_id`, `created_at`) VALUES
(3, 1, 2, '2025-04-22 14:44:40'),
(5, 1, 4, '2025-05-13 15:44:20'),
(6, 4, 1, '2025-05-13 17:12:55'),
(7, 6, 1, '2025-05-15 18:10:07'),
(9, 1, 7, '2025-05-17 17:56:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) NOT NULL,
  `post_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(1, 3, 1, '2025-04-10 13:44:39'),
(3, 1, 1, '2025-04-10 13:44:54'),
(5, 5, 1, '2025-04-14 10:42:59'),
(6, 2, 1, '2025-04-22 15:00:05'),
(7, 5, 3, '2025-04-24 20:17:33'),
(8, 3, 3, '2025-04-24 20:17:36'),
(9, 2, 3, '2025-04-24 20:17:50'),
(10, 5, 6, '2025-05-15 17:55:56'),
(11, 6, 1, '2025-05-17 10:47:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) NOT NULL,
  `chat_id` bigint(20) NOT NULL,
  `receiver` bigint(20) NOT NULL,
  `sender_id` bigint(20) NOT NULL,
  `content` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `messages`
--

INSERT INTO `messages` (`id`, `chat_id`, `receiver`, `sender_id`, `content`, `sent_at`) VALUES
(25, 1, 0, 1, 'hola', '2025-05-13 18:23:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `content` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `image_url`, `created_at`) VALUES
(1, 1, 'Mi primera Publicacion!\r\n\r\n#programacion', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743431806/dreamconnect/posts/post_67eaa87cabd9f.jpg', '2025-03-31 14:36:46'),
(2, 2, 'Segunda publicacion!\r\n\r\n#viral\r\n#posts\r\n#dreamconnect', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743431940/dreamconnect/posts/post_67eaa9015a356.jpg', '2025-03-31 14:39:00'),
(3, 4, 'proyecto musical numero 1!\r\n\r\n#music\r\n#studio', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743533155/dreamconnect/posts/post_67ec34607e206.jpg', '2025-04-01 18:45:56'),
(5, 1, 'prueba', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743687345/dreamconnect/posts/post_67ee8eaf36ca4.jpg', '2025-04-03 13:35:45'),
(6, 7, 'Hola esta es mi primera publicacion!\r\n\r\ndiseño grafico!!', 'https://res.cloudinary.com/dqd65syro/image/upload/v1747348376/dreamconnect/posts/post_68266b95a2e54.jpg', '2025-05-15 22:32:57'),
(7, 1, 'mi tercer post!!', 'https://res.cloudinary.com/dqd65syro/image/upload/v1747488559/dreamconnect/posts/post_68288f2cbff75.jpg', '2025-05-17 13:29:20'),
(8, 1, 'mi 4 posts', 'https://res.cloudinary.com/dqd65syro/image/upload/v1747488597/dreamconnect/posts/post_68288f539dccb.jpg', '2025-05-17 13:29:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqr`
--

CREATE TABLE `pqr` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tipo_solicitud` varchar(50) NOT NULL,
  `mensaje` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pqr`
--

INSERT INTO `pqr` (`id`, `email`, `tipo_solicitud`, `mensaje`) VALUES
(1, 'antonioortega.alum@insestatut.cat', 'Solicitud de ayuda', 'Hola podrian revisar mi perfil que mi imagen no se visualiza, gracias quedo atento!'),
(2, 'hjgsahjsa@gmail.com', 'Solicitud de ayuda', 'hola me podrian ayudar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `birthdate` date DEFAULT NULL,
  `sexo` enum('hombre','mujer','otro','') DEFAULT '',
  `disability_type` enum('visual','auditiva','motriz','otra','') DEFAULT '',
  `accessibility_preferences` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `portfolio_link` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nombre`, `apellido`, `username`, `email`, `password`, `birthdate`, `sexo`, `disability_type`, `accessibility_preferences`, `location`, `portfolio_link`, `profile_image`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'Antoniooo', 'Ortega', 'anton.ort01', 'antonioortega.alum@insestatut.cat', '$2y$10$yBMSgSw7XsBM7Btp8EvFXeDKceDwZwc.m9MIDDYceAvAw5Dxj8Tx6', '2003-11-15', 'hombre', 'visual', 'Subtítulos', '', '', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743430378/dreamconnect/profile_images/user_1.jpg', 0, '2025-03-31 13:43:36', '2025-05-17 11:52:41'),
(2, 'Juan', 'Torres', 'juan123', 'juan@gmail.com', '$2y$10$uLxhXlqTSsDcUiXRPaEkSOZYXsz4NjyXY9p6vs7ZUwPkTEd7KzF5C', '2003-11-15', 'hombre', 'auditiva', 'Subtítulos', 'Terrassa', 'https://www.youtube.com/', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743431997/dreamconnect/profile_images/user_2.jpg', 0, '2025-03-31 14:38:09', '2025-03-31 14:39:56'),
(3, 'lucas', 'garcia', 'lucas_02', 'lucas@gmail.com', '$2y$10$MdIFOlY2BMu2.WCPehpdpOAkH8vgwfw3GcGRWkfgVN.bAjhlcUkH.', '2000-11-15', 'hombre', 'auditiva', 'Lector de pantalla', 'Terrassa', 'https://www.youtube.com/', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743688763/dreamconnect/profile_images/user_3.jpg', 0, '2025-04-01 14:09:30', '2025-04-03 13:59:22'),
(4, 'tom', 'Torres', 'tom_09', 'tom@gmail.com', '$2y$10$8PtkKQdiRKT892KAALJ.L.T8jYQhF4E8SoBqNZsuzYUfrXgLiltK2', '2000-12-16', 'hombre', '', 'Subtítulos', 'Terrassa', 'https://www.youtube.com/', 'https://res.cloudinary.com/dqd65syro/image/upload/v1743689182/dreamconnect/profile_images/user_4.webp', 0, '2025-04-01 18:40:40', '2025-04-03 14:06:21'),
(5, 'Tom ', 'Holland', 'tomholland', 'tomholland@gmail.com', '$2y$10$gHDomeBzoMwAhf7Tv/9gcuNhbJZ91cSZtL17dY0qCWO78HCnvBYSW', '0003-11-15', 'hombre', 'visual', '', 'Terrassa', NULL, NULL, 0, '2025-05-15 17:19:28', '2025-05-15 17:19:28'),
(6, 'test2', 'test2', 'test2', 'test2@gmail.com', '$2y$10$7n8aL1llfV22ymE/JdqVFuYJMZCaDBul7nCGA4DFL8qJvmHYrMfaS', '2003-03-03', 'hombre', 'auditiva', NULL, 'barcelona', 'prueba', NULL, 0, '2025-05-15 17:30:14', '2025-05-15 18:08:52'),
(7, 'Judit', 'Valiente', 'juditvaliente03', 'judit.valiente03@gmail.com', '$2y$10$Lwr4J21gHxOeiHc9PmdZ0ORjLIiMxeJ.Pnjd4dVoOEjq0lbMunM1a', '2003-10-29', 'mujer', 'visual', NULL, 'Barcelona', NULL, NULL, 0, '2025-05-15 22:29:30', '2025-05-15 22:29:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_skills`
--

CREATE TABLE `user_skills` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `skill_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user_skills`
--

INSERT INTO `user_skills` (`id`, `user_id`, `skill_name`) VALUES
(3, 1, 'deportes'),
(1, 1, 'musica'),
(2, 1, 'programacion'),
(6, 2, 'deportes'),
(4, 2, 'musica'),
(5, 2, 'programacion'),
(7, 3, 'deportes'),
(8, 4, 'musica'),
(9, 5, 'musica'),
(10, 6, 'pintura'),
(12, 7, 'Diseño grafico'),
(11, 7, 'pintura');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_chats_user1` (`user1_id`),
  ADD KEY `fk_chats_user2` (`user2_id`);

--
-- Indices de la tabla `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comments_post` (`post_id`),
  ADD KEY `fk_comments_user` (`user_id`);

--
-- Indices de la tabla `followers`
--
ALTER TABLE `followers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `follower_id` (`follower_id`,`following_id`),
  ADD KEY `fk_followers_following` (`following_id`);

--
-- Indices de la tabla `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`post_id`),
  ADD KEY `fk_likes_post` (`post_id`);

--
-- Indices de la tabla `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receiver` (`receiver`),
  ADD KEY `fk_messages_chat` (`chat_id`),
  ADD KEY `fk_messages_sender` (`sender_id`);

--
-- Indices de la tabla `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_posts_user` (`user_id`);

--
-- Indices de la tabla `pqr`
--
ALTER TABLE `pqr`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- Indices de la tabla `user_skills`
--
ALTER TABLE `user_skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`skill_name`),
  ADD KEY `idx_user_skills_user_id` (`user_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `followers`
--
ALTER TABLE `followers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pqr`
--
ALTER TABLE `pqr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `user_skills`
--
ALTER TABLE `user_skills`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `fk_chats_user1` FOREIGN KEY (`user1_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_chats_user2` FOREIGN KEY (`user2_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `followers`
--
ALTER TABLE `followers`
  ADD CONSTRAINT `fk_followers_follower` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_followers_following` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_likes_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_chat` FOREIGN KEY (`chat_id`) REFERENCES `chats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `user_skills`
--
ALTER TABLE `user_skills`
  ADD CONSTRAINT `user_skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
