-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-09-2025 a las 05:22:43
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
-- Base de datos: `ppp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dto_students`
--

CREATE TABLE `dto_students` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `carnet` varchar(50) NOT NULL,
  `edad` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `ciclo` int(11) NOT NULL,
  `materia` varchar(150) NOT NULL,
  `nota` decimal(5,2) DEFAULT NULL,
  `faltas` int(11) DEFAULT 0,
  `tardanzas` int(11) DEFAULT 0,
  `asistencia` int(11) DEFAULT 0,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dto_students`
--

INSERT INTO `dto_students` (`id`, `nombre`, `carnet`, `edad`, `anio`, `ciclo`, `materia`, `nota`, `faltas`, `tardanzas`, `asistencia`, `observaciones`) VALUES
(8, 'Donald José Quintana altamirano', '21-07677-0', 0, 5, 2, 'Proyecto Integrador II', 69.00, 1, 2, 12, 'Nada'),
(10, 'Donald José Quintana altamirano', '21-07677-0', 0, 5, 2, 'Patrones de Diseño', 89.00, 1, 3, 11, 'nada'),
(11, 'Donald José Quintana altamirano', '21-07677-0', 0, 5, 1, 'Administración de Servicios de Redes II', 70.00, 2, 0, 13, 'nada'),
(12, 'Donald José Quintana altamirano', '21-07677-0', 0, 5, 1, 'Ingeniería del Software', 72.00, 0, 0, 15, 'nada'),
(13, 'Donald José Quintana altamirano', '21-07677-0', 0, 1, 1, 'Inglés', 80.00, 0, 0, 15, 'ninguna'),
(14, 'Donald José Quintana altamirano', '21-07677-0', 0, 2, 1, 'Física', 86.00, 1, 1, 13, 'Nada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `anio` int(11) NOT NULL,
  `ciclo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id`, `nombre`, `anio`, `ciclo`) VALUES
(78, 'Actividad Estudiantil I', 1, 1),
(79, 'Biología General', 1, 1),
(80, 'Comunicación y Lenguaje', 1, 1),
(81, 'Filosofía', 1, 1),
(82, 'Historia de Nicaragua', 1, 1),
(83, 'Inglés', 1, 1),
(84, 'Matemática Básica', 1, 1),
(85, 'Cálculo I', 1, 2),
(86, 'Educación Ambiental', 1, 2),
(87, 'Electiva de Actividad Estudiantil II', 1, 2),
(88, 'Fundamentos de Informática', 1, 2),
(89, 'Inglés Aplicado I', 1, 2),
(90, 'Laboratorio de Lógica de Programación', 1, 2),
(91, 'Lógica de Programación', 1, 2),
(92, 'Ofimática Aplicada', 1, 2),
(93, 'Cálculo II', 2, 1),
(94, 'Física', 2, 1),
(95, 'Inglés Aplicado II', 2, 1),
(96, 'Laboratorio de Programación Estructurada', 2, 1),
(97, 'Matemática Discreta', 2, 1),
(98, 'Programación Estructurada', 2, 1),
(99, 'Optativa I', 2, 1),
(100, 'Álgebra Lineal', 2, 2),
(101, 'Algoritmos y Estructuras de Datos', 2, 2),
(102, 'Aplicaciones de Estructuras de Datos', 2, 2),
(103, 'Circuitos Lógicos', 2, 2),
(104, 'Inglés Aplicado III', 2, 2),
(105, 'Investigación I', 2, 2),
(106, 'Electiva I: Diseño de Página Web', 2, 2),
(107, 'Electiva I: Tópicos Avanzados de Ofimática', 2, 2),
(108, 'Actividad Estudiantil III', 3, 1),
(109, 'Arquitectura de Computadores', 3, 1),
(110, 'Diseño de Base de Datos', 3, 1),
(111, 'Infraestructura TIC I', 3, 1),
(112, 'Programación Orientada a Objetos', 3, 1),
(113, 'Sistemas Gestores de Base de Datos I', 3, 1),
(114, 'Electiva II: Administración General', 3, 1),
(115, 'Electiva II: Contabilidad Financiera I', 3, 1),
(116, 'Infraestructura TIC II', 3, 2),
(117, 'Introducción a las Estructuras de Bases de Datos', 3, 2),
(118, 'Investigación II', 3, 2),
(119, 'Programación Visual I', 3, 2),
(120, 'Sistemas Gestores de Base de Datos II', 3, 2),
(121, 'Sistemas Operativos', 3, 2),
(122, 'Electiva III: Contabilidad de Costo I', 3, 2),
(123, 'Electiva III: Estadística Introductoria', 3, 2),
(124, 'Administración de Sistemas Operativos', 4, 1),
(125, 'Diseño de Redes', 4, 1),
(126, 'Programación Orientada a la Web I', 4, 1),
(127, 'Programación Visual II', 4, 1),
(128, 'Electiva IV: Reparación y Mantenimiento de Computadores', 4, 1),
(129, 'Electiva IV: Tratamiento Digital de Imágenes', 4, 1),
(130, 'Electiva V: Plataformas LMS', 4, 1),
(131, 'Electiva V (Robótica Educativa)', 4, 1),
(132, 'Optativa II', 4, 1),
(133, 'Administración de Servicios de Redes I', 4, 2),
(134, 'Análisis y Diseño de Sistemas de Información', 4, 2),
(135, 'Formulación de Proyectos', 4, 2),
(136, 'Programación Orientada a la Web II', 4, 2),
(137, 'Sistemas de Información Geográfica', 4, 2),
(138, 'Electiva VI: Dirección de RRHH', 4, 2),
(139, 'Electiva VI: Mercadotecnia I', 4, 2),
(140, 'Electiva VII: Procesos Aleatorios', 4, 2),
(141, 'Electiva VII: Cálculo de Probabilidad', 4, 2),
(142, 'Administración de Servicios de Redes II', 5, 1),
(143, 'Ingeniería del Software', 5, 1),
(144, 'Introducción a la Seguridad en Redes', 5, 1),
(145, 'Proyecto Integrador I', 5, 1),
(146, 'Electiva VIII: Programación en Android', 5, 1),
(147, 'Electiva VIII: Programación para Windows Phone', 5, 1),
(148, 'Optativa III', 5, 1),
(149, 'Patrones de Diseño', 5, 2),
(150, 'Prácticas Profesionales', 5, 2),
(151, 'Proyecto Integrador II', 5, 2),
(152, 'Electiva IX: Validación de Aplicaciones bajo Filosofía OWASP', 5, 2),
(153, 'Electiva IX: Introducción a los CMS', 5, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `materia_id` int(11) NOT NULL,
  `nota` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','viewer') NOT NULL DEFAULT 'viewer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `role`) VALUES
(1, 'Donald17', '220323', 'admin'),
(2, '21-07677-0', '123456', 'viewer');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dto_students`
--
ALTER TABLE `dto_students`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `materia_id` (`materia_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `dto_students`
--
ALTER TABLE `dto_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `notas_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `dto_students` (`id`),
  ADD CONSTRAINT `notas_ibfk_2` FOREIGN KEY (`materia_id`) REFERENCES `materias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
