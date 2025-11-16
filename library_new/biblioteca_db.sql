-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-11-2025 a las 23:29:32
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
-- Base de datos: `biblioteca_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `authors`
--

CREATE TABLE `authors` (
  `id_author` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `authors`
--

INSERT INTO `authors` (`id_author`, `first_name`, `last_name`, `nationality`, `created_at`) VALUES
(1, 'Gabriel', 'García Márquez', 'Colombiano', '2025-11-14 23:51:57'),
(2, 'Isabel', 'Allende', 'Chilena', '2025-11-14 23:51:57'),
(3, 'Mario', 'Vargas Llosa', 'Peruano', '2025-11-14 23:51:57'),
(4, 'Julio', 'Cortázar', 'Argentino', '2025-11-14 23:51:57'),
(5, 'Jorge Luis', 'Borges', 'Argentino', '2025-11-14 23:51:57'),
(6, 'Kelvin', 'Manaure', 'Venezuela', '2025-11-15 01:53:38'),
(7, 'Paulo', 'Cohelo', 'Brasil', '2025-11-15 03:28:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `books`
--

CREATE TABLE `books` (
  `id_book` int(11) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `id_author` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `books`
--

INSERT INTO `books` (`id_book`, `isbn`, `title`, `publication_year`, `id_author`, `created_at`) VALUES
(1, '978-8437604947', 'Cien años de soledad', '1967', 1, '2025-11-14 23:51:57'),
(2, '978-8401337208', 'La casa de los espíritus', '1982', 2, '2025-11-14 23:51:57'),
(3, '978-8466333721', 'La ciudad y los perros', '1963', 3, '2025-11-14 23:51:57'),
(4, '978-8432216420', 'Rayuela', '1963', 4, '2025-11-14 23:51:57'),
(5, '978-8478889016', 'Ficciones', '1944', 5, '2025-11-14 23:51:57'),
(6, '978-0307474728', 'El amor en los tiempos del cólera', '1985', 1, '2025-11-14 23:51:57'),
(7, '978-8437604946', 'Titi me pregunto', '2023', 6, '2025-11-15 04:00:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `loans`
--

CREATE TABLE `loans` (
  `id_loan` int(11) NOT NULL,
  `id_book` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('active','returned','overdue') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `loans`
--

INSERT INTO `loans` (`id_loan`, `id_book`, `id_user`, `loan_date`, `return_date`, `status`, `created_at`) VALUES
(1, 1, 2, '2024-01-10', NULL, 'active', '2025-11-14 23:51:57'),
(2, 3, 3, '2024-01-05', '2024-01-12', 'returned', '2025-11-14 23:51:57'),
(3, 2, 2, '2024-01-08', NULL, 'active', '2025-11-14 23:51:57'),
(4, 7, 7, '2025-11-15', '2025-11-15', 'returned', '2025-11-15 04:22:42'),
(5, 6, 5, '2025-11-15', NULL, 'active', '2025-11-15 04:28:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `role` enum('admin','reader') DEFAULT 'reader',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `email`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@biblioteca.com', 'Administrador Principal', 'admin', '2025-11-14 23:51:57'),
(2, 'lector1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lector1@email.com', 'Juan Pérez', 'reader', '2025-11-14 23:51:57'),
(3, 'maria22', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maria@email.com', 'María García', 'reader', '2025-11-14 23:51:57'),
(4, 'testuser', '$2y$10$KS0A1z7Azh724cGZfkaNoO/0FTIDuEbeSlZA7UlfY2E3l7PhOfBku', 'test@test.com', 'Test User', 'reader', '2025-11-15 00:37:11'),
(5, 'ale', '$2y$10$N30ZRvAGEIYjHCot5liIiuKSH2iIB2vN8FoX639.nGbOiBf5Wpk0W', 'alejandrojoseamador2004@gmail.com', 'Alejandro Jose Amador Martinez', 'admin', '2025-11-15 00:38:31'),
(6, 'alejandro11', '$2y$10$GgRJ5SJgmrvHWPXlU/vSv.Kj/FiJv/.RZ7nR898j..E9e5rkpzCpi', 'adays1972@gmail.com', 'Ignacio Alejandro Martinez Cisneros', 'reader', '2025-11-15 01:16:25'),
(7, 'ignacio_acm_32', '$2y$10$rpbg7O7IebkodM7A52LBJeT9CRpUA9wmctF58Ue9gK/oX3UWQGRjC', 'adays37@gmail.com', 'Alex Gargolas', 'reader', '2025-11-15 01:22:14'),
(8, 'messi', '$2y$10$.VyrQnSPqG9IHf75vbCYMeQNeizHXCv1sJTXaNupEeozpuAI55ZWy', 'alejandroama04@gmail.com', 'Lionel Andres Messi Cuchittini', 'reader', '2025-11-15 05:01:49'),
(9, 'rial', '$2y$10$jyq3Mo9lcRLbrZdtN4a.1.ShGjOX4NMeeV1.r6zd8LlX5rMYJCVxO', 'rial@gmail.com', 'rial rial rial', 'reader', '2025-11-15 20:52:08');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id_author`);

--
-- Indices de la tabla `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id_book`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `id_author` (`id_author`);

--
-- Indices de la tabla `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id_loan`),
  ADD KEY `id_book` (`id_book`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `authors`
--
ALTER TABLE `authors`
  MODIFY `id_author` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `books`
--
ALTER TABLE `books`
  MODIFY `id_book` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `loans`
--
ALTER TABLE `loans`
  MODIFY `id_loan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`id_author`) REFERENCES `authors` (`id_author`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
