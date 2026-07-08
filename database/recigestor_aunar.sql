-- =============================================================================
-- CREACIÓN DE LA BASE DE DATOS PARA RECIGESTOR - UNIVERSIDAD AUTÓNOMA DE NARIÑO
-- SEDE VILLAVICENCIO
-- Sistema de puntos por cantidad acumulada (Resolución 2184 de 2019)
-- =============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `recigestor_aunar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `recigestor_aunar`;

DELIMITER $$
--
-- Procedimiento: Actualizar estadísticas diarias (Adaptado al nuevo sistema)
-- Ahora cuenta la cantidad de residuos totales en lugar de depender del peso.
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `actualizar_estadisticas_diarias`(IN `fecha_consulta` DATE)
BEGIN
    INSERT INTO estadisticas_diarias (fecha, total_residuos, total_puntos, usuarios_activos, contenedor_mas_usado)
    SELECT 
        DATE(r.fecha) as fecha,
        COUNT(*) as total_residuos,
        SUM(h.puntos) as total_puntos,
        COUNT(DISTINCT r.usuario_id) as usuarios_activos,
        (SELECT r2.contenedor_id 
         FROM registros_reciclaje r2 
         WHERE DATE(r2.fecha) = fecha_consulta 
         GROUP BY r2.contenedor_id 
         ORDER BY COUNT(*) DESC 
         LIMIT 1) as contenedor_mas_usado
    FROM registros_reciclaje r
    LEFT JOIN historial_puntos h ON r.id = h.registro_id
    WHERE DATE(r.fecha) = fecha_consulta
    ON DUPLICATE KEY UPDATE
        total_residuos = VALUES(total_residuos),
        total_puntos = VALUES(total_puntos),
        usuarios_activos = VALUES(usuarios_activos),
        contenedor_mas_usado = VALUES(contenedor_mas_usado);
END$$

DELIMITER ;

-- --------------------------------------------------------
-- Estructura de tabla para `contenedores` (Canecas)
-- Totalmente alineado a la Resolución 2184 de 2019
-- --------------------------------------------------------
CREATE TABLE `contenedores` (
  `id` int(11) NOT NULL,
  `color` enum('blanco','verde','negro') NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `residuos_por_punto` int(11) NOT NULL DEFAULT 5 COMMENT 'Cantidad de residuos para 1 punto de bienestar',
  `color_hex` varchar(7) DEFAULT NULL,
  `icono` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `contenedores` (`id`, `color`, `descripcion`, `residuos_por_punto`, `color_hex`, `icono`) VALUES
(1, 'blanco', 'Residuos Aprovechables: Plástico, vidrio, metales, papel y cartón limpios.', 5, '#FFFFFF', 'fa-recycle'),
(2, 'verde', 'Residuos Orgánicos Aprovechables: Restos de comida, desechos agrícolas.', 5, '#4CAF50', 'fa-leaf'),
(3, 'negro', 'Residuos No Aprovechables: Papel higiénico, servilletas sucias, papeles metalizados.', 5, '#333333', 'fa-trash');

-- --------------------------------------------------------
-- Estructura de tabla para `tipos_residuo`
-- Actualizada para coincidir con las 3 canecas de la norma colombiana.
-- --------------------------------------------------------
CREATE TABLE `tipos_residuo` (
  `id` int(11) NOT NULL,
  `contenedor_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tipos_residuo` (`id`, `contenedor_id`, `nombre`, `descripcion`) VALUES
-- Blanco: Aprovechables
(1, 1, 'Plástico', 'Botellas, envases, bolsas limpias.'),
(2, 1, 'Vidrio', 'Botellas y frascos de vidrio no retornables.'),
(3, 1, 'Metales', 'Latas de aluminio, chatarra metálica limpia.'),
(4, 1, 'Papel', 'Hojas, cuadernos, archivo, sin arrugar ni engrapar.'),
(5, 1, 'Cartón', 'Cajas de cartón corrugado, plegadizas, limpias.'),
-- Verde: Orgánicos
(6, 2, 'Restos de Comida', 'Sobras de frutas, verduras, cáscaras.'),
(7, 2, 'Residuos de Jardín', 'Hojas secas, pasto, flores.'),
-- Negro: No Aprovechables
(8, 3, 'Papel Higiénico', 'Papel higiénico usado.'),
(9, 3, 'Servilletas Sucias', 'Servilletas, pañuelos desechables usados.'),
(10, 3, 'Papeles Metalizados', 'Empaques de frituras, chocolatinas, icopor.');

-- --------------------------------------------------------
-- Estructura de tabla para `programas` (Carreras)
-- Separamos los programas para tener una gestión más robusta.
-- --------------------------------------------------------
CREATE TABLE `programas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `tipo` enum('profesional','tecnologia') NOT NULL DEFAULT 'profesional'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `programas` (`id`, `nombre`, `tipo`) VALUES
(1, 'Administración de Empresas', 'profesional'),
(2, 'Contaduría Pública', 'profesional'),
(3, 'Ingeniería Informática', 'profesional'),
(4, 'Seguridad y Salud en el Trabajo', 'profesional'),
(5, 'Diseño Visual', 'profesional'),
(6, 'Decoración de Interiores', 'tecnologia'),
(7, 'Gestión de la Seguridad y Salud en el Trabajo', 'tecnologia');

-- --------------------------------------------------------
-- Estructura de tabla para la tabla `usuarios`
-- Adaptada a los requerimientos de la Autónoma de Nariño.
-- --------------------------------------------------------
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `clave` varchar(255) NOT NULL COMMENT 'Hash de contraseña (bcrypt)',
  `programa_id` int(11) DEFAULT NULL,
  `semestre` varchar(20) DEFAULT NULL COMMENT 'Ej: 9, 2026-I',
  `jornada` enum('diurna','nocturna','sabatina') NOT NULL,
  `puntos_bienestar` int(11) NOT NULL DEFAULT 0,
  `rol` enum('user','admin') NOT NULL DEFAULT 'user',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `ultimo_login` datetime DEFAULT NULL,
  `intentos_fallidos` int(11) NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Ejemplo de inserción con el nuevo dominio de correo
INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `telefono`, `clave`, `programa_id`, `semestre`, `jornada`, `puntos_bienestar`, `rol`, `activo`, `fecha_registro`, `remember_token`) VALUES
(1, 'Juan Pérez', 'juan.perez@campusvirtual.aunarvillavicencio.edu.co', '3009876543', '$2y$10$...', 3, '9', 'sabatina', 2, 'user', 1, NOW(), NULL),
(2, 'María Administradora', 'admin@campusvirtual.aunarvillavicencio.edu.co', '3001234567', '$2y$10$...', NULL, NULL, 'diurna', 0, 'admin', 1, NOW(), NULL);

-- --------------------------------------------------------
-- Estructura de tabla para `registros_reciclaje`
-- ¡CAMBIO FUNDAMENTAL! Ahora la columna clave es 'cantidad' en lugar de 'peso_estimado'.
-- --------------------------------------------------------
CREATE TABLE `registros_reciclaje` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `contenedor_id` int(11) NOT NULL,
  `tipo_residuo_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1 COMMENT 'Cantidad de residuos depositados de una vez',
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Estructura de tabla para `historial_puntos`
-- Se adapta para registrar la "ganancia" cuando se completa un ciclo de 5.
-- --------------------------------------------------------
CREATE TABLE `historial_puntos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `registro_id` int(11) DEFAULT NULL COMMENT 'El registro que gatilló la ganancia del punto',
  `puntos` int(11) NOT NULL COMMENT 'Puntos ganados o canjeados en esta transacción',
  `tipo` enum('ganancia','canje') NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Estructura de tabla para `configuracion_sistema`
-- --------------------------------------------------------
CREATE TABLE `configuracion_sistema` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `configuracion_sistema` (`clave`, `valor`, `descripcion`) VALUES
('puntos_minimos_canje', '10', 'Puntos mínimos para realizar canjes de bienestar'),
('dias_expiracion_puntos', '180', 'Días para que expiren los puntos sin uso (6 meses)'),
('residuos_por_punto_blanco', '5', 'Residuos en caneca blanca para ganar 1 punto'),
('residuos_por_punto_verde', '5', 'Residuos en caneca verde para ganar 1 punto'),
('residuos_por_punto_negro', '5', 'Residuos en caneca negra para ganar 1 punto');

-- --------------------------------------------------------
-- Estructura de tabla para `estadisticas_diarias`
-- --------------------------------------------------------
CREATE TABLE `estadisticas_diarias` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `total_residuos` int(11) NOT NULL DEFAULT 0,
  `total_puntos` int(11) NOT NULL DEFAULT 0,
  `usuarios_activos` int(11) NOT NULL DEFAULT 0,
  `contenedor_mas_usado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Otras tablas de soporte (simplificadas)
-- --------------------------------------------------------
CREATE TABLE `canjes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `puntos_canjeados` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `estado` enum('pendiente','completado','cancelado') DEFAULT 'pendiente',
  `fecha_solicitud` datetime DEFAULT current_timestamp(),
  `fecha_completado` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('info','success','warning','error') DEFAULT 'info',
  `leida` tinyint(1) DEFAULT 0,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `logs_acceso` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(255) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- VISTA: Para el perfil de usuario y tableros de informes
-- --------------------------------------------------------
CREATE VIEW `vista_resumen_usuario` AS
SELECT 
    u.id,
    u.nombre,
    u.correo,
    p.nombre AS programa,
    u.semestre,
    u.jornada,
    u.puntos_bienestar,
    COUNT(r.id) AS total_residuos_depositados,
    SUM(r.cantidad) AS unidades_totales,
    MAX(r.fecha) AS ultimo_reciclaje,
    -- Calculamos los puntos totales ganados con reciclaje desde el historial
    COALESCE((SELECT SUM(h2.puntos) FROM historial_puntos h2 WHERE h2.usuario_id = u.id AND h2.tipo = 'ganancia'), 0) AS total_puntos_ganados
FROM usuarios u
LEFT JOIN programas p ON u.programa_id = p.id
LEFT JOIN registros_reciclaje r ON u.id = r.usuario_id
WHERE u.rol = 'user'
GROUP BY u.id;

-- --------------------------------------------------------
-- INDICES Y CLAVES PRIMARIAS/FORÁNEAS
-- --------------------------------------------------------
ALTER TABLE `contenedores` ADD PRIMARY KEY (`id`);
ALTER TABLE `tipos_residuo` ADD PRIMARY KEY (`id`), ADD KEY `contenedor_id` (`contenedor_id`);
ALTER TABLE `programas` ADD PRIMARY KEY (`id`);
ALTER TABLE `usuarios` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `correo` (`correo`), ADD KEY `programa_id` (`programa_id`);
ALTER TABLE `registros_reciclaje` ADD PRIMARY KEY (`id`), ADD KEY `usuario_id` (`usuario_id`), ADD KEY `contenedor_id` (`contenedor_id`), ADD KEY `tipo_residuo_id` (`tipo_residuo_id`), ADD KEY `idx_fecha` (`fecha`);
ALTER TABLE `historial_puntos` ADD PRIMARY KEY (`id`), ADD KEY `usuario_id` (`usuario_id`), ADD KEY `registro_id` (`registro_id`);
ALTER TABLE `configuracion_sistema` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `clave` (`clave`);
ALTER TABLE `estadisticas_diarias` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `fecha` (`fecha`), ADD KEY `contenedor_mas_usado` (`contenedor_mas_usado`);
ALTER TABLE `canjes` ADD PRIMARY KEY (`id`), ADD KEY `usuario_id` (`usuario_id`);
ALTER TABLE `notificaciones` ADD PRIMARY KEY (`id`), ADD KEY `usuario_id` (`usuario_id`);
ALTER TABLE `logs_acceso` ADD PRIMARY KEY (`id`), ADD KEY `usuario_id` (`usuario_id`);

-- Auto-incrementos
ALTER TABLE `contenedores` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `tipos_residuo` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
ALTER TABLE `programas` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
ALTER TABLE `usuarios` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `registros_reciclaje` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `historial_puntos` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `configuracion_sistema` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `estadisticas_diarias` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `canjes` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `notificaciones` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `logs_acceso` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Llaves foráneas
ALTER TABLE `tipos_residuo` ADD CONSTRAINT `tipos_residuo_ibfk_1` FOREIGN KEY (`contenedor_id`) REFERENCES `contenedores` (`id`) ON DELETE CASCADE;
ALTER TABLE `usuarios` ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) ON DELETE SET NULL;
ALTER TABLE `registros_reciclaje` ADD CONSTRAINT `registros_reciclaje_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
ALTER TABLE `registros_reciclaje` ADD CONSTRAINT `registros_reciclaje_ibfk_2` FOREIGN KEY (`contenedor_id`) REFERENCES `contenedores` (`id`);
ALTER TABLE `registros_reciclaje` ADD CONSTRAINT `registros_reciclaje_ibfk_3` FOREIGN KEY (`tipo_residuo_id`) REFERENCES `tipos_residuo` (`id`);
ALTER TABLE `historial_puntos` ADD CONSTRAINT `historial_puntos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
ALTER TABLE `historial_puntos` ADD CONSTRAINT `historial_puntos_ibfk_2` FOREIGN KEY (`registro_id`) REFERENCES `registros_reciclaje` (`id`) ON DELETE SET NULL;
ALTER TABLE `canjes` ADD CONSTRAINT `canjes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
ALTER TABLE `logs_acceso` ADD CONSTRAINT `logs_acceso_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
ALTER TABLE `estadisticas_diarias` ADD CONSTRAINT `estadisticas_diarias_ibfk_1` FOREIGN KEY (`contenedor_mas_usado`) REFERENCES `contenedores` (`id`) ON DELETE SET NULL;

COMMIT;