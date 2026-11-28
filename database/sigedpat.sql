-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2026 a las 18:45:41
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sigedpat`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `jefe_id` int(11) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id`, `nombre`, `descripcion`, `jefe_id`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'MESA DE PARTES', 'Recepción y registro de documentos', 4, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(2, 'SECRETARÍA GENERAL', 'Gestión documental y administrativa', 3, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(3, 'ALCALDÍA', 'Despacho de alcaldía', 2, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(4, 'RENTAS', 'Administración tributaria', 5, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(5, 'DESARROLLO URBANO', 'Licencias de construcción y habilitaciones', 6, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(6, 'SERVICIOS PÚBLICOS', 'Limpieza, parques y ornato', 7, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(7, 'DESARROLLO SOCIAL', 'Programas sociales y asistencia', NULL, 1, '2026-06-06 05:05:07', NULL),
(8, 'ADMINISTRACIÓN', 'Recursos humanos y logística', 1, 1, '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(9, 'ASESORÍA LEGAL', 'Asesoramiento jurídico', NULL, 1, '2026-06-06 05:05:07', NULL),
(10, 'PLANEAMIENTO', 'Planificación y presupuesto', NULL, 1, '2026-06-06 05:05:07', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id` bigint(20) NOT NULL,
  `fk_usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `entidad` varchar(50) NOT NULL,
  `entidad_id` int(11) DEFAULT NULL,
  `datos_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`datos_anteriores`)),
  `datos_nuevos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`datos_nuevos`)),
  `ip_origen` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `nivel` enum('INFO','WARNING','ERROR','CRITICAL') DEFAULT 'INFO',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id`, `fk_usuario_id`, `accion`, `entidad`, `entidad_id`, `datos_anteriores`, `datos_nuevos`, `ip_origen`, `user_agent`, `nivel`, `created_at`) VALUES
(1, 1, 'LOGIN', 'usuarios', 1, NULL, '{\"email\":\"admin@muniyau.gob.pe\",\"rol\":\"ADMINISTRADOR\"}', '127.0.0.1', NULL, 'INFO', '2026-11-28 12:27:36'),
(2, 4, 'CREAR', 'tramites', 14, NULL, '{\"expediente\":\"EXP-2026-0014\",\"prioridad_ml\":\"ALTA\"}', '127.0.0.1', NULL, 'INFO', '2026-11-28 12:27:36'),
(3, 6, 'ACTUALIZAR', 'tramites', 8, NULL, '{\"estado\":\"OBSERVADO\",\"area\":\"DESARROLLO URBANO\"}', '127.0.0.1', NULL, 'WARNING', '2026-11-28 12:27:36'),
(4, 1, 'ACTUALIZAR', 'configuraciones', 17, NULL, '{\"clave\":\"SISTEMA_NOMBRE\",\"valor\":\"SIGDOC-YAU\"}', '127.0.0.1', NULL, 'INFO', '2026-11-28 12:27:36'),
(5, 1, 'REENTRENAR_ML', 'ml_modelos', NULL, NULL, '{\"modelos_activos\":4,\"entidad\":\"Municipalidad de Yau\"}', '127.0.0.1', NULL, 'INFO', '2026-11-28 12:27:37');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `ciudadanos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `ciudadanos` (
`id` int(11)
,`tipo_persona` enum('NATURAL','JURIDICA')
,`tipo_documento` enum('DNI','CE','RUC','PASAPORTE')
,`num_documento` varchar(15)
,`email` varchar(150)
,`telefono` varchar(15)
,`estado` tinyint(4)
,`created_at` datetime
,`updated_at` datetime
,`nombres` varchar(150)
,`ape_paterno` varchar(100)
,`ape_materno` varchar(100)
,`apellidos` varchar(201)
,`direccion` varchar(500)
,`razon_social` varchar(250)
,`estado_sunat` varchar(50)
,`condicion` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuraciones`
--

CREATE TABLE `configuraciones` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `tipo_dato` enum('STRING','INT','FLOAT','BOOLEAN','JSON') DEFAULT 'STRING',
  `grupo` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuraciones`
--

INSERT INTO `configuraciones` (`id`, `clave`, `valor`, `tipo_dato`, `grupo`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'ML_API_URL', 'http://localhost:5000/api/v1', 'STRING', 'machine_learning', 'URL de la API de ML', '2026-06-06 05:05:07', NULL),
(2, 'ML_API_KEY', 'sigedpat-ml-key-2026', 'STRING', 'machine_learning', 'API Key para autenticación ML', '2026-06-06 05:05:07', NULL),
(3, 'ML_TIMEOUT_SEGUNDOS', '5', 'INT', 'machine_learning', 'Timeout de llamada a API ML', '2026-06-06 05:05:07', NULL),
(4, 'ML_FALLBACK_MANUAL', 'true', 'BOOLEAN', 'machine_learning', 'Usar reglas manuales si ML falla', '2026-06-06 05:05:07', NULL),
(5, 'ML_REENTRENAR_DOMINGO', 'true', 'BOOLEAN', 'machine_learning', 'Reentrenar automático los domingos', '2026-06-06 05:05:07', NULL),
(6, 'ML_UMBRAL_CONFIANZA', '0.6', 'FLOAT', 'machine_learning', 'Confianza mínima para aceptar predicción', '2026-06-06 05:05:07', NULL),
(7, 'ML_UMBRAL_RETRASO', '0.7', 'FLOAT', 'machine_learning', 'Probabilidad para alerta de retraso', '2026-06-06 05:05:07', NULL),
(8, 'TIEMPO_SESION_MINUTOS', '30', 'INT', 'seguridad', 'Tiempo máximo de inactividad', '2026-06-06 05:05:07', NULL),
(9, 'INTENTOS_LOGIN_MAX', '5', 'INT', 'seguridad', 'Máximos intentos de login antes de bloqueo', '2026-06-06 05:05:07', NULL),
(10, 'NOTIFICAR_CAMBIO_ESTADO', 'true', 'BOOLEAN', 'notificaciones', 'Notificar al cambiar estado del trámite', '2026-06-06 05:05:07', NULL),
(11, 'SMTP_HOST', 'smtp.gmail.com', 'STRING', 'correo', 'Servidor SMTP', '2026-06-06 05:05:07', NULL),
(12, 'SMTP_PORT', '587', 'INT', 'correo', 'Puerto SMTP', '2026-06-06 05:05:07', NULL),
(13, 'SMTP_USUARIO', '', 'STRING', 'correo', 'Usuario SMTP', '2026-06-06 05:05:07', NULL),
(14, 'SMTP_PASSWORD', '', 'STRING', 'correo', 'Password SMTP', '2026-06-06 05:05:07', NULL),
(15, 'BACKUP_HORA', '03:00', 'STRING', 'backup', 'Hora de backup automático', '2026-06-06 05:05:07', NULL),
(16, 'BACKUP_RETENCION_DIAS', '30', 'INT', 'backup', 'Días de retención de backups', '2026-06-06 05:05:07', NULL),
(17, 'SISTEMA_NOMBRE', 'SIGDOC-YAU', 'STRING', 'sistema', 'Nombre del sistema', '2026-06-06 05:05:07', '2026-11-28 12:27:36'),
(18, 'SISTEMA_VERSION', '2.0.0', 'STRING', 'sistema', 'Versión actual', '2026-06-06 05:05:07', '2026-11-28 12:27:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convocatorias`
--

CREATE TABLE `convocatorias` (
  `id` int(11) NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `fk_area_id` int(11) DEFAULT NULL,
  `requisitos` text NOT NULL,
  `experiencia_min` int(11) NOT NULL DEFAULT 1,
  `nivel_requerido` enum('SECUNDARIA','TECNICO','BACHILLER','TITULADO','MAESTRIA') NOT NULL DEFAULT 'TECNICO',
  `vacantes` int(11) NOT NULL DEFAULT 1,
  `estado` enum('ACTIVA','CERRADA') NOT NULL DEFAULT 'ACTIVA',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `convocatorias`
--

INSERT INTO `convocatorias` (`id`, `codigo`, `titulo`, `fk_area_id`, `requisitos`, `experiencia_min`, `nivel_requerido`, `vacantes`, `estado`, `created_at`) VALUES
(1, 'CAS-2026-001', 'Especialista en Gestión Documental y Mesa de Partes Digital', 1, 'gestion documental, mesa de partes, ley 27444, archivo digital, atencion al ciudadano, ofimatica, tramites municipales', 2, 'BACHILLER', 2, 'ACTIVA', '2026-11-28 11:16:55'),
(2, 'CAS-2026-002', 'Analista de Sistemas y Ciencia de Datos Municipal', 10, 'python, machine learning, php, mysql, analisis de datos, power bi, desarrollo web, seguridad informatica', 2, 'TITULADO', 1, 'ACTIVA', '2026-11-28 11:16:55'),
(3, 'CAS-2026-003', 'Técnico Administrativo de Rentas y Tributación', 4, 'tributacion municipal, rentas, excel avanzado, siaf, cobranza coactiva, atencion al contribuyente', 1, 'TECNICO', 2, 'ACTIVA', '2026-11-28 11:16:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id` int(11) NOT NULL,
  `fk_tramite_id` int(11) NOT NULL,
  `fk_usuario_subio_id` int(11) NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `tipo_mime` varchar(100) NOT NULL,
  `tamano_bytes` bigint(20) NOT NULL,
  `tipo_documento` enum('SOLICITUD','INFORME','RESOLUCION','OFICIO','MEMORANDUM','DECLARACION','COMPROBANTE','OTRO') NOT NULL,
  `hash_sha256` varchar(64) DEFAULT NULL,
  `folios` int(11) DEFAULT NULL,
  `estado` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ml_modelos`
--

CREATE TABLE `ml_modelos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `version` varchar(20) NOT NULL,
  `tipo` varchar(50) NOT NULL COMMENT 'clasificador, regresor, detector',
  `ruta_archivo` varchar(500) NOT NULL,
  `metrica_accuracy` decimal(5,4) DEFAULT NULL,
  `metrica_precision` decimal(5,4) DEFAULT NULL,
  `metrica_recall` decimal(5,4) DEFAULT NULL,
  `metrica_f1` decimal(5,4) DEFAULT NULL,
  `metrica_mae` decimal(10,4) DEFAULT NULL,
  `metrica_r2` decimal(5,4) DEFAULT NULL,
  `metrica_auc_roc` decimal(5,4) DEFAULT NULL,
  `hiperparametros` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`hiperparametros`)),
  `features_importantes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features_importantes`)),
  `tamano_features` int(11) DEFAULT NULL,
  `estado` enum('ENTRENANDO','ACTIVO','OBSOLETO','FALLIDO') DEFAULT 'ENTRENANDO',
  `fecha_entreno` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ml_modelos`
--

INSERT INTO `ml_modelos` (`id`, `nombre`, `version`, `tipo`, `ruta_archivo`, `metrica_accuracy`, `metrica_precision`, `metrica_recall`, `metrica_f1`, `metrica_mae`, `metrica_r2`, `metrica_auc_roc`, `hiperparametros`, `features_importantes`, `tamano_features`, `estado`, `fecha_entreno`, `created_at`) VALUES
(1, 'prioridad_classifier', '20260606_051748', 'clasificador', 'ml/models/prioridad_classifier_v20260606_051748.pkl', 0.8295, NULL, NULL, 0.8479, NULL, NULL, NULL, NULL, '{\"complejidad\":0.32,\"tipo_tramite_id\":0.28,\"urgencia_declarada\":0.18,\"hora_ingreso\":0.09,\"documentos_adjuntos\":0.07,\"dia_semana\":0.06}', 12, 'ACTIVO', '2026-11-28 12:27:36', '2026-11-28 12:27:36'),
(2, 'retraso_classifier', '20260606_051802', 'detector', 'ml/models/retraso_classifier_v20260606_051802.pkl', 0.6605, NULL, NULL, 0.4192, NULL, NULL, 0.7549, NULL, '{\"dias_transcurridos\":0.41,\"tiempo_estimado\":0.25,\"observaciones_count\":0.19,\"reasignaciones\":0.15}', 8, 'ACTIVO', '2026-11-28 12:27:36', '2026-11-28 12:27:36'),
(3, 'tiempo_regressor', '20260606_051831', 'regresor', 'ml/models/tiempo_regressor_v20260606_051831.pkl', NULL, NULL, NULL, NULL, 3.8991, 0.8522, NULL, NULL, '{\"tipo_tramite_id\":0.38,\"complejidad\":0.27,\"area_id\":0.18,\"ciudadano_tipo\":0.10,\"documentos_adjuntos\":0.07}', 10, 'ACTIVO', '2026-11-28 12:27:36', '2026-11-28 12:27:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ml_predicciones`
--

CREATE TABLE `ml_predicciones` (
  `id` bigint(20) NOT NULL,
  `fk_tramite_id` int(11) NOT NULL,
  `fk_modelo_id` int(11) NOT NULL,
  `prioridad_predicha` enum('ALTA','MEDIA','BAJA') DEFAULT NULL,
  `tiempo_estimado_horas` decimal(10,2) DEFAULT NULL,
  `probabilidad_retraso` decimal(5,4) DEFAULT NULL,
  `score_confianza` decimal(5,4) DEFAULT NULL,
  `features_used` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features_used`)),
  `tiempo_ejecucion_ms` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `fk_usuario_id` int(11) DEFAULT NULL,
  `fk_tramite_id` int(11) DEFAULT NULL,
  `fk_ciudadano_id` int(11) DEFAULT NULL,
  `tipo` enum('SISTEMA','EMAIL') NOT NULL,
  `asunto` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(4) DEFAULT 0,
  `fecha_envio` datetime DEFAULT current_timestamp(),
  `fecha_lectura` datetime DEFAULT NULL,
  `estado_envio` enum('PENDIENTE','ENVIADO','FALLIDO','LEIDO') DEFAULT 'PENDIENTE',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `fk_usuario_id`, `fk_tramite_id`, `fk_ciudadano_id`, `tipo`, `asunto`, `mensaje`, `leido`, `fecha_envio`, `fecha_lectura`, `estado_envio`, `created_at`) VALUES
(1, 1, NULL, NULL, 'SISTEMA', 'Bienvenido a SIGDOC-YAU v2.0', 'Plataforma de Gestión Documental y Selección de Currículos con IA activa para la Municipalidad Provincial de Yau.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36'),
(2, 1, 7, NULL, 'SISTEMA', 'Alerta ML: Posible retraso en Desarrollo Urbano', 'El expediente EXP-2026-0007 presenta 84% de probabilidad de retraso. Se recomienda atención prioritaria.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36'),
(3, 1, 8, NULL, 'SISTEMA', 'Cuello de botella detectado en Desarrollo Urbano', 'El área concentra 3 trámites críticos pendientes con demora superior al promedio.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36'),
(4, 6, 7, NULL, 'SISTEMA', 'Expediente crítico asignado a su área', 'EXP-2026-0007 (Conformidad de Obra) requiere revisión urgente por alerta predictiva.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36'),
(5, 5, 9, NULL, 'SISTEMA', 'Trámite derivado a Rentas', 'El expediente EXP-2026-0009 fue derivado a su área para evaluación.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36'),
(6, 4, 14, NULL, 'SISTEMA', 'Prioridad ALTA asignada por IA', 'EXP-2026-0014 fue clasificado con prioridad ALTA por el modelo Random Forest.', 0, '2026-11-28 12:27:36', NULL, 'ENVIADO', '2026-11-28 12:27:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id`, `nombre`, `modulo`, `accion`, `descripcion`, `created_at`) VALUES
(1, 'Ver dashboard', 'dashboard', 'ver', NULL, '2026-06-06 05:05:25'),
(2, 'Crear dashboard', 'dashboard', 'crear', NULL, '2026-06-06 05:05:25'),
(3, 'Editar dashboard', 'dashboard', 'editar', NULL, '2026-06-06 05:05:25'),
(4, 'Eliminar dashboard', 'dashboard', 'eliminar', NULL, '2026-06-06 05:05:25'),
(5, 'Ver usuarios', 'usuarios', 'ver', NULL, '2026-06-06 05:05:25'),
(6, 'Crear usuarios', 'usuarios', 'crear', NULL, '2026-06-06 05:05:25'),
(7, 'Editar usuarios', 'usuarios', 'editar', NULL, '2026-06-06 05:05:25'),
(8, 'Eliminar usuarios', 'usuarios', 'eliminar', NULL, '2026-06-06 05:05:25'),
(9, 'Ver roles', 'roles', 'ver', NULL, '2026-06-06 05:05:25'),
(10, 'Crear roles', 'roles', 'crear', NULL, '2026-06-06 05:05:25'),
(11, 'Editar roles', 'roles', 'editar', NULL, '2026-06-06 05:05:25'),
(12, 'Eliminar roles', 'roles', 'eliminar', NULL, '2026-06-06 05:05:25'),
(13, 'Ver ciudadanos', 'ciudadanos', 'ver', NULL, '2026-06-06 05:05:25'),
(14, 'Crear ciudadanos', 'ciudadanos', 'crear', NULL, '2026-06-06 05:05:25'),
(15, 'Editar ciudadanos', 'ciudadanos', 'editar', NULL, '2026-06-06 05:05:25'),
(16, 'Eliminar ciudadanos', 'ciudadanos', 'eliminar', NULL, '2026-06-06 05:05:25'),
(17, 'Ver tramites', 'tramites', 'ver', NULL, '2026-06-06 05:05:25'),
(18, 'Crear tramites', 'tramites', 'crear', NULL, '2026-06-06 05:05:25'),
(19, 'Editar tramites', 'tramites', 'editar', NULL, '2026-06-06 05:05:25'),
(20, 'Eliminar tramites', 'tramites', 'eliminar', NULL, '2026-06-06 05:05:25'),
(21, 'Ver documentos', 'documentos', 'ver', NULL, '2026-06-06 05:05:25'),
(22, 'Crear documentos', 'documentos', 'crear', NULL, '2026-06-06 05:05:25'),
(23, 'Editar documentos', 'documentos', 'editar', NULL, '2026-06-06 05:05:25'),
(24, 'Eliminar documentos', 'documentos', 'eliminar', NULL, '2026-06-06 05:05:25'),
(25, 'Ver notificaciones', 'notificaciones', 'ver', NULL, '2026-06-06 05:05:25'),
(26, 'Crear notificaciones', 'notificaciones', 'crear', NULL, '2026-06-06 05:05:25'),
(27, 'Editar notificaciones', 'notificaciones', 'editar', NULL, '2026-06-06 05:05:25'),
(28, 'Eliminar notificaciones', 'notificaciones', 'eliminar', NULL, '2026-06-06 05:05:25'),
(29, 'Ver reportes', 'reportes', 'ver', NULL, '2026-06-06 05:05:25'),
(30, 'Crear reportes', 'reportes', 'crear', NULL, '2026-06-06 05:05:25'),
(31, 'Editar reportes', 'reportes', 'editar', NULL, '2026-06-06 05:05:25'),
(32, 'Eliminar reportes', 'reportes', 'eliminar', NULL, '2026-06-06 05:05:25'),
(33, 'Ver auditoria', 'auditoria', 'ver', NULL, '2026-06-06 05:05:25'),
(34, 'Crear auditoria', 'auditoria', 'crear', NULL, '2026-06-06 05:05:25'),
(35, 'Editar auditoria', 'auditoria', 'editar', NULL, '2026-06-06 05:05:25'),
(36, 'Eliminar auditoria', 'auditoria', 'eliminar', NULL, '2026-06-06 05:05:25'),
(37, 'Ver configuracion', 'configuracion', 'ver', NULL, '2026-06-06 05:05:25'),
(38, 'Crear configuracion', 'configuracion', 'crear', NULL, '2026-06-06 05:05:25'),
(39, 'Editar configuracion', 'configuracion', 'editar', NULL, '2026-06-06 05:05:25'),
(40, 'Eliminar configuracion', 'configuracion', 'eliminar', NULL, '2026-06-06 05:05:25'),
(41, 'Ver ml', 'ml', 'ver', NULL, '2026-06-06 05:05:25'),
(42, 'Crear ml', 'ml', 'crear', NULL, '2026-06-06 05:05:25'),
(43, 'Editar ml', 'ml', 'editar', NULL, '2026-06-06 05:05:25'),
(44, 'Eliminar ml', 'ml', 'eliminar', NULL, '2026-06-06 05:05:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id` int(11) NOT NULL,
  `tipo_persona` enum('NATURAL','JURIDICA') NOT NULL,
  `tipo_documento` enum('DNI','CE','RUC','PASAPORTE') NOT NULL,
  `num_documento` varchar(15) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id`, `tipo_persona`, `tipo_documento`, `num_documento`, `email`, `telefono`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'NATURAL', 'DNI', '70451289', 'mateo.rojas@correo.pe', '954112201', 1, '2026-11-28 12:27:36', NULL),
(2, 'NATURAL', 'DNI', '46128930', 'carmen.valverde@correo.pe', '954112202', 1, '2026-11-28 12:27:36', NULL),
(3, 'NATURAL', 'DNI', '72938411', 'angel.sanchez@correo.pe', '954112203', 1, '2026-11-28 12:27:36', NULL),
(4, 'NATURAL', 'DNI', '43219876', 'rosa.gutierrez@correo.pe', '954112204', 1, '2026-11-28 12:27:36', NULL),
(5, 'NATURAL', 'DNI', '75120934', 'renzo.campos@correo.pe', '954112205', 1, '2026-11-28 12:27:36', NULL),
(6, 'NATURAL', 'DNI', '48901234', 'fiorella.pacheco@correo.pe', '954112206', 1, '2026-11-28 12:27:36', NULL),
(7, 'JURIDICA', 'RUC', '20604518921', 'contacto@inversionesyau.pe', '954112207', 1, '2026-11-28 12:27:36', NULL),
(8, 'JURIDICA', 'RUC', '20608934112', 'proyectos@andinasur.pe', '954112208', 1, '2026-11-28 12:27:36', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_juridicas`
--

CREATE TABLE `personas_juridicas` (
  `id` int(11) NOT NULL,
  `fk_persona_id` int(11) NOT NULL,
  `razon_social` varchar(250) NOT NULL,
  `estado_sunat` varchar(50) DEFAULT NULL,
  `condicion` varchar(50) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `distrito` varchar(100) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `ubigeo` varchar(6) DEFAULT NULL,
  `direccion_completa` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas_juridicas`
--

INSERT INTO `personas_juridicas` (`id`, `fk_persona_id`, `razon_social`, `estado_sunat`, `condicion`, `direccion`, `distrito`, `provincia`, `departamento`, `ubigeo`, `direccion_completa`, `created_at`, `updated_at`) VALUES
(1, 7, 'INVERSIONES COMERCIALES YAU S.A.C.', 'ACTIVO', 'HABIDO', 'AV. COMERCIO 615', 'YAU', 'YAU', 'LIMA', '151001', 'AV. COMERCIO 615, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(2, 8, 'CONSTRUCTORA ANDINA DEL SUR E.I.R.L.', 'ACTIVO', 'HABIDO', 'JR. BOLOGNESI 290', 'YAU', 'YAU', 'LIMA', '151001', 'JR. BOLOGNESI 290, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_naturales`
--

CREATE TABLE `personas_naturales` (
  `id` int(11) NOT NULL,
  `fk_persona_id` int(11) NOT NULL,
  `nombres` varchar(150) NOT NULL,
  `ape_paterno` varchar(100) NOT NULL,
  `ape_materno` varchar(100) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `distrito` varchar(100) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `ubigeo` varchar(6) DEFAULT NULL,
  `direccion_completa` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas_naturales`
--

INSERT INTO `personas_naturales` (`id`, `fk_persona_id`, `nombres`, `ape_paterno`, `ape_materno`, `direccion`, `distrito`, `provincia`, `departamento`, `ubigeo`, `direccion_completa`, `created_at`, `updated_at`) VALUES
(1, 1, 'MATEO SEBASTIÁN', 'ROJAS', 'BENÍTEZ', 'JR. 28 DE JULIO 145', 'YAU', 'YAU', 'LIMA', '151001', 'JR. 28 DE JULIO 145, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(2, 2, 'CARMEN ROSA', 'VALVERDE', 'MENDOZA', 'AV. LIBERTAD 320', 'YAU', 'YAU', 'LIMA', '151001', 'AV. LIBERTAD 320, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(3, 3, 'ÁNGEL GABRIEL', 'SÁNCHEZ', 'LOZANO', 'CA. LOS PINOS 218', 'YAU', 'YAU', 'LIMA', '151001', 'CA. LOS PINOS 218, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(4, 4, 'ROSA MARÍA', 'GUTIÉRREZ', 'PEÑA', 'JR. GRAU 410', 'YAU', 'YAU', 'LIMA', '151001', 'JR. GRAU 410, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(5, 5, 'RENZO ALEJANDRO', 'CAMPOS', 'AGUILAR', 'PSJE. LAS FLORES 112', 'YAU', 'YAU', 'LIMA', '151001', 'PSJE. LAS FLORES 112, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL),
(6, 6, 'FIORELLA JAZMÍN', 'PACHECO', 'NÚÑEZ', 'AV. PROGRESO 508', 'YAU', 'YAU', 'LIMA', '151001', 'AV. PROGRESO 508, YAU, YAU, LIMA', '2026-11-28 12:27:36', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulantes_cv`
--

CREATE TABLE `postulantes_cv` (
  `id` int(11) NOT NULL,
  `fk_convocatoria_id` int(11) NOT NULL,
  `nombres_completos` varchar(180) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `nivel_educativo` enum('SECUNDARIA','TECNICO','BACHILLER','TITULADO','MAESTRIA') NOT NULL DEFAULT 'TECNICO',
  `anios_experiencia` decimal(4,1) NOT NULL DEFAULT 0.0,
  `habilidades` text NOT NULL,
  `resumen_cv` text DEFAULT NULL,
  `archivo_cv` varchar(255) DEFAULT NULL,
  `puntaje_ml` decimal(5,1) NOT NULL DEFAULT 0.0,
  `similitud_texto` decimal(5,1) NOT NULL DEFAULT 0.0,
  `categoria_ml` enum('ALTAMENTE_APTO','APTO','EN_EVALUACION','NO_APTO') NOT NULL DEFAULT 'EN_EVALUACION',
  `habilidades_coincidentes` text DEFAULT NULL,
  `explicacion_ml` text DEFAULT NULL,
  `modelo_version` varchar(60) DEFAULT 'tfidf-cosine-v1.0',
  `estado_seleccion` enum('EVALUADO','PRESELECCIONADO','ENTREVISTA','SELECCIONADO','DESCARTADO') NOT NULL DEFAULT 'EVALUADO',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `postulantes_cv`
--

INSERT INTO `postulantes_cv` (`id`, `fk_convocatoria_id`, `nombres_completos`, `dni`, `email`, `telefono`, `nivel_educativo`, `anios_experiencia`, `habilidades`, `resumen_cv`, `archivo_cv`, `puntaje_ml`, `similitud_texto`, `categoria_ml`, `habilidades_coincidentes`, `explicacion_ml`, `modelo_version`, `estado_seleccion`, `created_at`) VALUES
(1, 1, 'Lucía Fernanda Quispe Vargas', '71829340', 'lquispe@correo.pe', '987112233', 'TITULADO', 4.0, 'gestion documental, mesa de partes, ley 27444, archivo digital, atencion al ciudadano, ofimatica', 'Administradora con 4 años de experiencia liderando Mesa de Partes y digitalización de expedientes bajo la Ley 27444 en municipalidades provinciales.', NULL, 92.4, 86.2, 'ALTAMENTE_APTO', '[\"gestion documental\",\"mesa de partes\",\"ley 27444\",\"archivo digital\",\"atencion al ciudadano\",\"ofimatica\"]', 'Afinidad textual TF-IDF: 86.2% | Experiencia: 4/2 años (100%) | Formación: TITULADO (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'PRESELECCIONADO', '2026-11-28 11:16:55'),
(2, 1, 'Carlos Eduardo Mendoza Salas', '45671234', 'cmendoza@correo.pe', '991234567', 'BACHILLER', 2.0, 'mesa de partes, atencion al ciudadano, ofimatica, tramites municipales', 'Bachiller en Administración con 2 años atendiendo expedientes, registro documental y orientación ciudadana.', NULL, 76.8, 57.8, 'APTO', '[\"mesa de partes\",\"atencion al ciudadano\",\"ofimatica\",\"tramites municipales\"]', 'Afinidad textual TF-IDF: 57.8% | Experiencia: 2/2 años (100%) | Formación: BACHILLER (100%). Cumple con la mayoría de requisitos del puesto municipal.', 'tfidf-cosine-v1.0', 'EVALUADO', '2026-11-28 11:16:55'),
(3, 1, 'Diego Alonso Torres Huamán', '74561298', 'dtorres@correo.pe', '945667788', 'TECNICO', 1.0, 'ofimatica, soporte tecnico, atencion al cliente', 'Técnico en computación con 1 año de experiencia en atención al público y manejo de hojas de cálculo.', NULL, 41.5, 21.0, 'NO_APTO', '[\"ofimatica\"]', 'Afinidad textual TF-IDF: 21.0% | Experiencia: 1/2 años (50%) | Formación: TECNICO (56.7%). Baja afinidad respecto a las competencias solicitadas.', 'tfidf-cosine-v1.0', 'EVALUADO', '2026-11-28 11:16:55'),
(4, 2, 'Valeria Sofía Ramos Chávez', '72349811', 'vramos@correo.pe', '976543210', 'MAESTRIA', 3.5, 'python, machine learning, php, mysql, analisis de datos, power bi, desarrollo web', 'Ingeniera de Sistemas con Maestría en Ciencia de Datos. Implementó modelos predictivos en Scikit-Learn y plataformas web PHP/MySQL para el sector público.', NULL, 95.1, 91.1, 'ALTAMENTE_APTO', '[\"python\",\"machine learning\",\"php\",\"mysql\",\"analisis de datos\",\"power bi\",\"desarrollo web\"]', 'Afinidad textual TF-IDF: 91.1% | Experiencia: 3.5/2 años (100%) | Formación: MAESTRIA (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'ENTREVISTA', '2026-11-28 11:16:55'),
(5, 2, 'Jorge Luis Paredes Cárdenas', '48129033', 'jparedes@correo.pe', '964223344', 'TITULADO', 2.0, 'php, mysql, desarrollo web, analisis de datos', 'Ingeniero Informático especializado en aplicaciones web gubernamentales con PHP, bases de datos MySQL y reportería gerencial.', NULL, 74.2, 53.1, 'APTO', '[\"php\",\"mysql\",\"desarrollo web\",\"analisis de datos\"]', 'Afinidad textual TF-IDF: 53.1% | Experiencia: 2/2 años (100%) | Formación: TITULADO (100%). Cumple con la mayoría de requisitos del puesto municipal.', 'tfidf-cosine-v1.0', 'EVALUADO', '2026-11-28 11:16:55'),
(6, 3, 'Andrea Milagros Flores León', '70991122', 'aflores@correo.pe', '951223399', 'BACHILLER', 2.5, 'tributacion municipal, rentas, excel avanzado, siaf, atencion al contribuyente', 'Bachiller en Contabilidad con experiencia en recaudación de impuestos municipales, manejo de SIAF y atención a contribuyentes.', NULL, 89.6, 81.1, 'ALTAMENTE_APTO', '[\"tributacion municipal\",\"rentas\",\"excel avanzado\",\"siaf\",\"atencion al contribuyente\"]', 'Afinidad textual TF-IDF: 81.1% | Experiencia: 2.5/1 años (100%) | Formación: BACHILLER (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'PRESELECCIONADO', '2026-11-28 11:16:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `nivel` int(11) NOT NULL DEFAULT 0,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `nivel`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'ADMINISTRADOR', 'Acceso total al sistema', 1, 1, '2026-06-06 05:05:07', NULL),
(2, 'ALCALDIA', 'Visión ejecutiva y estratégica', 2, 1, '2026-06-06 05:05:07', NULL),
(3, 'SECRETARIA_GENERAL', 'Supervisión y control de calidad', 3, 1, '2026-06-06 05:05:07', NULL),
(4, 'MESA_PARTES', 'Registro y digitalización de trámites', 4, 1, '2026-06-06 05:05:07', NULL),
(5, 'JEFE_AREA', 'Gestión de trámites del área', 5, 1, '2026-06-06 05:05:07', NULL),
(6, 'PERSONAL_ADMIN', 'Atención de trámites asignados', 6, 1, '2026-06-06 05:05:07', NULL),
(7, 'CIUDADANO', 'Consulta de trámites propios', 7, 1, '2026-06-06 05:05:07', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles_permisos`
--

CREATE TABLE `roles_permisos` (
  `rol_id` int(11) NOT NULL,
  `permiso_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles_permisos`
--

INSERT INTO `roles_permisos` (`rol_id`, `permiso_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(1, 32),
(1, 33),
(1, 34),
(1, 35),
(1, 36),
(1, 37),
(1, 38),
(1, 39),
(1, 40),
(1, 41),
(1, 42),
(1, 43),
(1, 44),
(2, 1),
(2, 5),
(2, 9),
(2, 13),
(2, 17),
(2, 21),
(2, 25),
(2, 29),
(2, 33),
(2, 37),
(2, 41),
(3, 1),
(3, 2),
(3, 3),
(3, 13),
(3, 14),
(3, 15),
(3, 17),
(3, 18),
(3, 19),
(3, 29),
(3, 30),
(3, 31),
(4, 1),
(4, 2),
(4, 13),
(4, 14),
(4, 17),
(4, 18),
(4, 21),
(4, 22),
(5, 1),
(5, 2),
(5, 3),
(5, 13),
(5, 14),
(5, 15),
(5, 17),
(5, 18),
(5, 19),
(5, 21),
(5, 22),
(5, 23),
(5, 25),
(5, 26),
(5, 27),
(5, 29),
(5, 30),
(5, 31),
(6, 1),
(6, 2),
(6, 3),
(6, 13),
(6, 14),
(6, 15),
(6, 17),
(6, 18),
(6, 19),
(6, 21),
(6, 22),
(6, 23),
(6, 25),
(6, 26),
(6, 27);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento`
--

CREATE TABLE `seguimiento` (
  `id` int(11) NOT NULL,
  `fk_tramite_id` int(11) NOT NULL,
  `fk_usuario_id` int(11) NOT NULL,
  `fk_area_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado_anterior` varchar(50) DEFAULT NULL,
  `estado_nuevo` varchar(50) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `ip_origen` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `seguimiento`
--

INSERT INTO `seguimiento` (`id`, `fk_tramite_id`, `fk_usuario_id`, `fk_area_id`, `accion`, `descripcion`, `estado_anterior`, `estado_nuevo`, `metadata`, `ip_origen`, `created_at`) VALUES
(1, 1, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0001 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-08-25 19:27:36'),
(2, 1, 3, 4, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-08-26 19:27:36'),
(3, 1, 8, 4, 'FINALIZACION', 'Trámite resuelto y concluido con estado FINALIZADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'FINALIZADO', NULL, NULL, '2026-09-05 19:27:36'),
(4, 2, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0002 registrado en Mesa de Partes y priorizado por IA (BAJA).', NULL, 'PENDIENTE', NULL, NULL, '2026-09-07 19:27:36'),
(5, 2, 3, 1, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-09-08 19:27:36'),
(6, 2, 4, 1, 'FINALIZACION', 'Trámite resuelto y concluido con estado FINALIZADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'FINALIZADO', NULL, NULL, '2026-09-10 19:27:36'),
(7, 3, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0003 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-09-21 19:27:36'),
(8, 3, 3, 5, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-09-22 19:27:36'),
(9, 3, 9, 5, 'FINALIZACION', 'Trámite resuelto y concluido con estado APROBADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'APROBADO', NULL, NULL, '2026-10-10 19:27:36'),
(10, 4, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0004 registrado en Mesa de Partes y priorizado por IA (MEDIA).', NULL, 'PENDIENTE', NULL, NULL, '2026-10-04 19:27:36'),
(11, 4, 3, 4, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-10-05 19:27:36'),
(12, 4, 8, 4, 'FINALIZACION', 'Trámite resuelto y concluido con estado FINALIZADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'FINALIZADO', NULL, NULL, '2026-10-09 19:27:36'),
(13, 5, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0005 registrado en Mesa de Partes y priorizado por IA (MEDIA).', NULL, 'PENDIENTE', NULL, NULL, '2026-10-15 19:27:36'),
(14, 5, 3, 5, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-10-16 19:27:36'),
(15, 5, 9, 5, 'FINALIZACION', 'Trámite resuelto y concluido con estado FINALIZADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'FINALIZADO', NULL, NULL, '2026-10-27 18:27:36'),
(16, 6, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0006 registrado en Mesa de Partes y priorizado por IA (BAJA).', NULL, 'PENDIENTE', NULL, NULL, '2026-10-23 19:27:36'),
(17, 6, 3, 2, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-10-24 19:27:36'),
(18, 6, 3, 2, 'FINALIZACION', 'Trámite resuelto y concluido con estado FINALIZADO. Notificación enviada al ciudadano.', 'EN_REVISION', 'FINALIZADO', NULL, NULL, '2026-10-25 18:27:36'),
(19, 7, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0007 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-03 18:27:36'),
(20, 7, 3, 5, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-04 18:27:36'),
(21, 8, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0008 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-09 18:27:36'),
(22, 8, 3, 5, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-10 18:27:36'),
(23, 8, 9, 5, 'OBSERVACION', 'Se requiere adjuntar plano firmado por ingeniero colegiado para continuar el trámite.', 'EN_REVISION', 'OBSERVADO', NULL, NULL, '2026-11-14 18:27:36'),
(24, 9, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0009 registrado en Mesa de Partes y priorizado por IA (MEDIA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-12 18:27:36'),
(25, 9, 3, 4, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-13 18:27:36'),
(26, 10, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0010 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-18 18:27:36'),
(27, 10, 3, 6, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-19 18:27:36'),
(28, 11, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0011 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-16 18:27:36'),
(29, 11, 3, 5, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-17 18:27:36'),
(30, 12, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0012 registrado en Mesa de Partes y priorizado por IA (MEDIA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-24 18:27:36'),
(31, 12, 3, 2, 'DERIVACION', 'Expediente derivado al área técnica competente para evaluación.', 'PENDIENTE', 'DERIVADO', NULL, NULL, '2026-11-25 18:27:36'),
(32, 13, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0013 registrado en Mesa de Partes y priorizado por IA (BAJA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-27 18:27:36'),
(33, 14, 4, 1, 'REGISTRO', 'Expediente EXP-2026-0014 registrado en Mesa de Partes y priorizado por IA (ALTA).', NULL, 'PENDIENTE', NULL, NULL, '2026-11-28 18:27:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_tramites`
--

CREATE TABLE `tipo_tramites` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `codigo` varchar(20) NOT NULL COMMENT 'Código TUPA',
  `tiempo_promedio_dias` int(11) NOT NULL DEFAULT 15,
  `complejidad_default` int(11) NOT NULL DEFAULT 1 COMMENT '1=Simple, 2=Media, 3=Compleja',
  `requiere_documentos` tinyint(4) DEFAULT 1,
  `costo_soles` decimal(10,2) DEFAULT 0.00,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_tramites`
--

INSERT INTO `tipo_tramites` (`id`, `nombre`, `descripcion`, `codigo`, `tiempo_promedio_dias`, `complejidad_default`, `requiere_documentos`, `costo_soles`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Certificado de Posesión', NULL, 'T-001', 15, 2, 1, 25.00, 1, '2026-06-06 05:05:07', NULL),
(2, 'Licencia de Funcionamiento', NULL, 'T-002', 30, 3, 1, 150.00, 1, '2026-06-06 05:05:07', NULL),
(3, 'Certificado de Zonificación', NULL, 'T-003', 10, 2, 1, 30.00, 1, '2026-06-06 05:05:07', NULL),
(4, 'Constancia de Domicilio', NULL, 'T-004', 5, 1, 1, 5.00, 1, '2026-06-06 05:05:07', NULL),
(5, 'Solicitud de Información', NULL, 'T-005', 7, 1, 1, 0.00, 1, '2026-06-06 05:05:07', NULL),
(6, 'Licencia de Construcción', NULL, 'T-006', 45, 3, 1, 250.00, 1, '2026-06-06 05:05:07', NULL),
(7, 'Certificado de No Adeudo', NULL, 'T-007', 10, 2, 1, 15.00, 1, '2026-06-06 05:05:07', NULL),
(8, 'Permiso de Anuncio Publicitario', NULL, 'T-008', 15, 2, 1, 80.00, 1, '2026-06-06 05:05:07', NULL),
(9, 'Autorización de Evento', NULL, 'T-009', 20, 2, 1, 50.00, 1, '2026-06-06 05:05:07', NULL),
(10, 'Conformidad de Obra', NULL, 'T-010', 30, 3, 1, 200.00, 1, '2026-06-06 05:05:07', NULL),
(11, 'Copia Certificada', NULL, 'T-011', 3, 1, 1, 10.00, 1, '2026-06-06 05:05:07', NULL),
(12, 'Visación de Planos', NULL, 'T-012', 20, 3, 1, 120.00, 1, '2026-06-06 05:05:07', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tramites`
--

CREATE TABLE `tramites` (
  `id` int(11) NOT NULL,
  `codigo_expediente` varchar(50) NOT NULL,
  `fk_ciudadano_id` int(11) NOT NULL,
  `fk_tipo_tramite_id` int(11) NOT NULL,
  `fk_area_actual_id` int(11) NOT NULL,
  `fk_usuario_registro_id` int(11) NOT NULL,
  `fk_usuario_asignado_id` int(11) DEFAULT NULL,
  `asunto` varchar(300) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `complejidad` int(11) NOT NULL DEFAULT 1,
  `prioridad_manual` enum('ALTA','MEDIA','BAJA') DEFAULT 'MEDIA',
  `prioridad_ml` enum('ALTA','MEDIA','BAJA') DEFAULT NULL,
  `tiempo_estimado_dias` int(11) DEFAULT NULL COMMENT 'Predicho por ML',
  `probabilidad_retraso` decimal(5,2) DEFAULT NULL COMMENT '0.00 - 1.00',
  `alerta_retraso` tinyint(4) DEFAULT 0,
  `estado` enum('PENDIENTE','EN_REVISION','DERIVADO','OBSERVADO','APROBADO','RECHAZADO','ARCHIVADO','FINALIZADO') NOT NULL DEFAULT 'PENDIENTE',
  `veces_observado` int(11) DEFAULT 0,
  `veces_derivado` int(11) DEFAULT 0,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `fecha_asignacion` datetime DEFAULT NULL,
  `fecha_vencimiento` datetime DEFAULT NULL,
  `fecha_finalizacion` datetime DEFAULT NULL,
  `costo_total` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tramites`
--

INSERT INTO `tramites` (`id`, `codigo_expediente`, `fk_ciudadano_id`, `fk_tipo_tramite_id`, `fk_area_actual_id`, `fk_usuario_registro_id`, `fk_usuario_asignado_id`, `asunto`, `descripcion`, `complejidad`, `prioridad_manual`, `prioridad_ml`, `tiempo_estimado_dias`, `probabilidad_retraso`, `alerta_retraso`, `estado`, `veces_observado`, `veces_derivado`, `fecha_registro`, `fecha_asignacion`, `fecha_vencimiento`, `fecha_finalizacion`, `costo_total`, `created_at`, `updated_at`) VALUES
(1, 'EXP-2026-0001', 7, 2, 4, 4, 8, 'Licencia de Funcionamiento - Minimarket Central', 'Solicitud de licencia comercial para establecimiento en Av. Comercio 615.', 3, 'ALTA', 'ALTA', 12, 0.22, 0, 'FINALIZADO', 0, 2, '2026-08-25 19:27:36', '2026-08-26 19:27:36', '2026-09-06 19:27:36', '2026-09-05 19:27:36', 0.00, '2026-08-25 19:27:36', '2026-11-28 12:27:36'),
(2, 'EXP-2026-0002', 1, 4, 1, 4, 4, 'Constancia de Domicilio para trámite bancario', 'Solicitud de constancia domiciliaria en Jr. 28 de Julio 145.', 1, 'BAJA', 'BAJA', 4, 0.08, 0, 'FINALIZADO', 0, 1, '2026-09-07 19:27:36', '2026-09-08 19:27:36', '2026-09-11 19:27:36', '2026-09-10 19:27:36', 0.00, '2026-09-07 19:27:36', '2026-11-28 12:27:36'),
(3, 'EXP-2026-0003', 8, 6, 5, 4, 9, 'Licencia de Construcción - Edificio Multifamiliar', 'Proyecto de edificación de 3 niveles con planos aprobados en Jr. Bolognesi 290.', 3, 'ALTA', 'ALTA', 24, 0.45, 0, 'APROBADO', 1, 3, '2026-09-21 19:27:36', '2026-09-22 19:27:36', '2026-10-15 19:27:36', '2026-10-10 19:27:36', 0.00, '2026-09-21 19:27:36', '2026-11-28 12:27:36'),
(4, 'EXP-2026-0004', 2, 7, 4, 4, 8, 'Certificado de No Adeudo Tributario 2026', 'Certificado predial y de arbitrios al día para transferencia vehicular.', 2, 'MEDIA', 'MEDIA', 6, 0.14, 0, 'FINALIZADO', 0, 1, '2026-10-04 19:27:36', '2026-10-05 19:27:36', '2026-10-10 19:27:36', '2026-10-09 19:27:36', 0.00, '2026-10-04 19:27:36', '2026-11-28 12:27:36'),
(5, 'EXP-2026-0005', 3, 1, 5, 4, 9, 'Certificado de Posesión - Lote 14 Sector Norte', 'Constancia de posesión continua para trámite de servicios básicos.', 2, 'MEDIA', 'MEDIA', 14, 0.31, 0, 'FINALIZADO', 0, 2, '2026-10-15 19:27:36', '2026-10-16 19:27:36', '2026-10-29 18:27:36', '2026-10-27 18:27:36', 0.00, '2026-10-15 19:27:36', '2026-11-28 12:27:36'),
(6, 'EXP-2026-0006', 4, 11, 2, 4, 3, 'Copia Certificada de Resolución de Alcaldía', 'Solicita copia fedateada de resolución municipal emitida en 2025.', 1, 'BAJA', 'BAJA', 3, 0.06, 0, 'FINALIZADO', 0, 1, '2026-10-23 19:27:36', '2026-10-24 19:27:36', '2026-10-26 18:27:36', '2026-10-25 18:27:36', 0.00, '2026-10-23 19:27:36', '2026-11-28 12:27:36'),
(7, 'EXP-2026-0007', 8, 10, 5, 4, 9, 'Conformidad de Obra - Local Comercial', 'Inspección técnica final y conformidad de obra concluida.', 3, 'ALTA', 'ALTA', 18, 0.84, 1, 'EN_REVISION', 1, 3, '2026-11-03 18:27:36', '2026-11-04 18:27:36', '2026-11-21 18:27:36', NULL, 0.00, '2026-11-03 18:27:36', '2026-11-28 12:27:36'),
(8, 'EXP-2026-0008', 5, 3, 5, 4, 9, 'Certificado de Zonificación y Vías', 'Evaluación de parámetros urbanísticos para predio urbano en Psje. Las Flores.', 2, 'MEDIA', 'ALTA', 10, 0.78, 1, 'OBSERVADO', 2, 2, '2026-11-09 18:27:36', '2026-11-10 18:27:36', '2026-11-19 18:27:36', NULL, 0.00, '2026-11-09 18:27:36', '2026-11-28 12:27:36'),
(9, 'EXP-2026-0009', 7, 8, 4, 4, 8, 'Permiso de Anuncio Publicitario Luminoso', 'Autorización para letrero comercial en fachada principal.', 2, 'MEDIA', 'MEDIA', 11, 0.72, 1, 'DERIVADO', 0, 2, '2026-11-12 18:27:36', '2026-11-13 18:27:36', '2026-11-23 18:27:36', NULL, 0.00, '2026-11-12 18:27:36', '2026-11-28 12:27:36'),
(10, 'EXP-2026-0010', 6, 9, 6, 4, 7, 'Autorización de Feria Artesanal Plaza de Armas', 'Permiso temporal para feria de emprendedores locales de la Provincia de Yau.', 2, 'ALTA', 'ALTA', 8, 0.38, 0, 'EN_REVISION', 0, 1, '2026-11-18 18:27:36', '2026-11-19 18:27:36', '2026-11-26 18:27:36', NULL, 0.00, '2026-11-18 18:27:36', '2026-11-28 12:27:36'),
(11, 'EXP-2026-0011', 2, 12, 5, 4, NULL, 'Visación de Planos para Subdivisión de Lote', 'Revisión y visación técnica de planos perimétricos y memoria descriptiva.', 3, 'ALTA', 'ALTA', 16, 0.65, 1, 'DERIVADO', 0, 2, '2026-11-16 18:27:36', NULL, '2026-12-02 18:27:36', NULL, 0.00, '2026-11-16 18:27:36', '2026-11-28 12:27:36'),
(12, 'EXP-2026-0012', 1, 5, 2, 4, 3, 'Solicitud de Acceso a la Información Pública', 'Requerimiento amparado en la Ley de Transparencia sobre presupuesto de obras.', 1, 'MEDIA', 'MEDIA', 5, 0.18, 0, 'EN_REVISION', 0, 1, '2026-11-24 18:27:36', '2026-11-25 18:27:36', '2026-11-29 18:27:36', NULL, 0.00, '2026-11-24 18:27:36', '2026-11-28 12:27:36'),
(13, 'EXP-2026-0013', 3, 7, 4, 4, NULL, 'Certificado de No Adeudo - Predio Urbano', 'Verificación de estado de cuenta de impuesto predial.', 1, 'MEDIA', 'BAJA', 5, 0.12, 0, 'PENDIENTE', 0, 0, '2026-11-27 18:27:36', NULL, '2026-12-02 18:27:36', NULL, 0.00, '2026-11-27 18:27:36', '2026-11-28 12:27:36'),
(14, 'EXP-2026-0014', 6, 2, 1, 4, NULL, 'Licencia de Funcionamiento - Cafetería Municipal', 'Apertura de cafetería y pastelería artesanal en Av. Progreso 508.', 2, 'ALTA', 'ALTA', 10, 0.25, 0, 'PENDIENTE', 0, 0, '2026-11-28 18:27:36', NULL, '2026-12-08 18:27:36', NULL, 0.00, '2026-11-28 18:27:36', '2026-11-28 12:27:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tramite_areas`
--

CREATE TABLE `tramite_areas` (
  `id` int(11) NOT NULL,
  `fk_tramite_id` int(11) NOT NULL,
  `fk_area_id` int(11) NOT NULL,
  `fk_usuario_derivo_id` int(11) DEFAULT NULL,
  `fecha_ingreso` datetime DEFAULT current_timestamp(),
  `fecha_salida` datetime DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `activo` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tramite_areas`
--

INSERT INTO `tramite_areas` (`id`, `fk_tramite_id`, `fk_area_id`, `fk_usuario_derivo_id`, `fecha_ingreso`, `fecha_salida`, `observacion`, `activo`) VALUES
(1, 1, 4, 4, '2026-08-25 19:27:36', '2026-09-05 19:27:36', NULL, 0),
(2, 2, 1, 4, '2026-09-07 19:27:36', '2026-09-10 19:27:36', NULL, 0),
(3, 3, 5, 4, '2026-09-21 19:27:36', '2026-10-10 19:27:36', NULL, 0),
(4, 4, 4, 4, '2026-10-04 19:27:36', '2026-10-09 19:27:36', NULL, 0),
(5, 5, 5, 4, '2026-10-15 19:27:36', '2026-10-27 18:27:36', NULL, 0),
(6, 6, 2, 4, '2026-10-23 19:27:36', '2026-10-25 18:27:36', NULL, 0),
(7, 7, 5, 4, '2026-11-03 18:27:36', NULL, NULL, 1),
(8, 8, 5, 4, '2026-11-09 18:27:36', NULL, NULL, 1),
(9, 9, 4, 4, '2026-11-12 18:27:36', NULL, NULL, 1),
(10, 10, 6, 4, '2026-11-18 18:27:36', NULL, NULL, 1),
(11, 11, 5, 4, '2026-11-16 18:27:36', NULL, NULL, 1),
(12, 12, 2, 4, '2026-11-24 18:27:36', NULL, NULL, 1),
(13, 13, 4, 4, '2026-11-27 18:27:36', NULL, NULL, 1),
(14, 14, 1, 4, '2026-11-28 18:27:36', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `dni` varchar(8) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `rol_id` int(11) NOT NULL,
  `area_id` int(11) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `ultimo_acceso` datetime DEFAULT NULL,
  `token_recuperacion` varchar(255) DEFAULT NULL,
  `token_expiracion` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombres`, `apellidos`, `email`, `password_hash`, `dni`, `telefono`, `direccion`, `foto`, `rol_id`, `area_id`, `estado`, `ultimo_acceso`, `token_recuperacion`, `token_expiracion`, `created_at`, `updated_at`) VALUES
(1, 'Ricardo Alonso', 'Salazar Chávez', 'admin@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '42819304', '987601101', NULL, NULL, 1, 8, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(2, 'Patricia Elena', 'Huamán Quispe', 'alcaldia@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '40192837', '987601102', NULL, NULL, 2, 3, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(3, 'Fernando José', 'Cárdenas Vega', 'secretaria@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '43918274', '987601103', NULL, NULL, 3, 2, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(4, 'Milagros Sofía', 'Torres Paredes', 'mesapartes@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '71482930', '987601104', NULL, NULL, 4, 1, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(5, 'Luis Alberto', 'Navarro Ríos', 'jefe.rentas@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '41728394', '987601105', NULL, NULL, 5, 4, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(6, 'Claudia Vanessa', 'Morales León', 'jefe.urbano@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '44829103', '987601106', NULL, NULL, 5, 5, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(7, 'Héctor Daniel', 'Vargas Silva', 'jefe.servicios@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '45910283', '987601107', NULL, NULL, 5, 6, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(8, 'Gabriela Lucía', 'Flores Castillo', 'asistente.rentas@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '72918345', '987601108', NULL, NULL, 6, 4, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL),
(9, 'Kevin Mauricio', 'Delgado Cruz', 'asistente.urbano@muniyau.gob.pe', '$2y$10$v5VTEwTSQSzhWUXdPmkcdOIEv77Dx/z.Odqzbh20I2B1GHyYBMKu6', '73829104', '987601109', NULL, NULL, 6, 5, 1, NULL, NULL, NULL, '2026-11-28 12:27:36', NULL);

-- --------------------------------------------------------

--
-- Estructura para la vista `ciudadanos`
--
DROP TABLE IF EXISTS `ciudadanos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ciudadanos`  AS SELECT `p`.`id` AS `id`, `p`.`tipo_persona` AS `tipo_persona`, `p`.`tipo_documento` AS `tipo_documento`, `p`.`num_documento` AS `num_documento`, `p`.`email` AS `email`, `p`.`telefono` AS `telefono`, `p`.`estado` AS `estado`, `p`.`created_at` AS `created_at`, `p`.`updated_at` AS `updated_at`, `pn`.`nombres` AS `nombres`, `pn`.`ape_paterno` AS `ape_paterno`, `pn`.`ape_materno` AS `ape_materno`, concat_ws(' ',`pn`.`ape_paterno`,`pn`.`ape_materno`) AS `apellidos`, `pn`.`direccion_completa` AS `direccion`, `pj`.`razon_social` AS `razon_social`, `pj`.`estado_sunat` AS `estado_sunat`, `pj`.`condicion` AS `condicion` FROM ((`personas` `p` left join `personas_naturales` `pn` on(`pn`.`fk_persona_id` = `p`.`id`)) left join `personas_juridicas` `pj` on(`pj`.`fk_persona_id` = `p`.`id`)) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD KEY `fk_area_jefe` (`jefe_id`);

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_entidad` (`entidad`,`entidad_id`),
  ADD KEY `idx_usuario_audit` (`fk_usuario_id`),
  ADD KEY `idx_fecha_audit` (`created_at`);

--
-- Indices de la tabla `configuraciones`
--
ALTER TABLE `configuraciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `convocatorias`
--
ALTER TABLE `convocatorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_doc_usuario` (`fk_usuario_subio_id`),
  ADD KEY `idx_tramite_doc` (`fk_tramite_id`);

--
-- Indices de la tabla `ml_modelos`
--
ALTER TABLE `ml_modelos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_modelo_version` (`nombre`,`version`);

--
-- Indices de la tabla `ml_predicciones`
--
ALTER TABLE `ml_predicciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mlpred_modelo` (`fk_modelo_id`),
  ADD KEY `idx_tramite_pred` (`fk_tramite_id`),
  ADD KEY `idx_fecha_pred` (`created_at`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_tramite` (`fk_tramite_id`),
  ADD KEY `idx_usuario_notif` (`fk_usuario_id`),
  ADD KEY `idx_ciudadano_notif` (`fk_ciudadano_id`),
  ADD KEY `idx_leido` (`leido`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_permiso` (`modulo`,`accion`,`nombre`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_persona_doc` (`tipo_documento`,`num_documento`),
  ADD KEY `idx_num_doc` (`num_documento`);

--
-- Indices de la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pjur_persona` (`fk_persona_id`);

--
-- Indices de la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pnat_persona` (`fk_persona_id`);

--
-- Indices de la tabla `postulantes_cv`
--
ALTER TABLE `postulantes_cv`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_postulante_conv` (`fk_convocatoria_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `roles_permisos`
--
ALTER TABLE `roles_permisos`
  ADD PRIMARY KEY (`rol_id`,`permiso_id`),
  ADD KEY `fk_rp_permiso` (`permiso_id`);

--
-- Indices de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_seg_usuario` (`fk_usuario_id`),
  ADD KEY `fk_seg_area` (`fk_area_id`),
  ADD KEY `idx_tramite_seg` (`fk_tramite_id`),
  ADD KEY `idx_fecha_seg` (`created_at`);

--
-- Indices de la tabla `tipo_tramites`
--
ALTER TABLE `tipo_tramites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `tramites`
--
ALTER TABLE `tramites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_expediente` (`codigo_expediente`),
  ADD KEY `fk_tram_tipo` (`fk_tipo_tramite_id`),
  ADD KEY `fk_tram_usr_reg` (`fk_usuario_registro_id`),
  ADD KEY `fk_tram_usr_asig` (`fk_usuario_asignado_id`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_prioridad_ml` (`prioridad_ml`),
  ADD KEY `idx_fecha_registro` (`fecha_registro`),
  ADD KEY `idx_area_estado` (`fk_area_actual_id`,`estado`),
  ADD KEY `idx_alerta_retraso` (`alerta_retraso`),
  ADD KEY `fk_tram_persona` (`fk_ciudadano_id`);

--
-- Indices de la tabla `tramite_areas`
--
ALTER TABLE `tramite_areas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ta_area` (`fk_area_id`),
  ADD KEY `fk_ta_usuario` (`fk_usuario_derivo_id`),
  ADD KEY `idx_tramite_area` (`fk_tramite_id`,`activo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_usr_rol` (`rol_id`),
  ADD KEY `fk_usr_area` (`area_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `configuraciones`
--
ALTER TABLE `configuraciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `convocatorias`
--
ALTER TABLE `convocatorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ml_modelos`
--
ALTER TABLE `ml_modelos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ml_predicciones`
--
ALTER TABLE `ml_predicciones`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `postulantes_cv`
--
ALTER TABLE `postulantes_cv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `tipo_tramites`
--
ALTER TABLE `tipo_tramites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tramites`
--
ALTER TABLE `tramites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `tramite_areas`
--
ALTER TABLE `tramite_areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `areas`
--
ALTER TABLE `areas`
  ADD CONSTRAINT `fk_area_jefe` FOREIGN KEY (`jefe_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD CONSTRAINT `fk_audit_usuario` FOREIGN KEY (`fk_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `fk_doc_tramite` FOREIGN KEY (`fk_tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_doc_usuario` FOREIGN KEY (`fk_usuario_subio_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `ml_predicciones`
--
ALTER TABLE `ml_predicciones`
  ADD CONSTRAINT `fk_mlpred_modelo` FOREIGN KEY (`fk_modelo_id`) REFERENCES `ml_modelos` (`id`),
  ADD CONSTRAINT `fk_mlpred_tramite` FOREIGN KEY (`fk_tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notif_persona` FOREIGN KEY (`fk_ciudadano_id`) REFERENCES `personas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notif_tramite` FOREIGN KEY (`fk_tramite_id`) REFERENCES `tramites` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notif_usuario` FOREIGN KEY (`fk_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  ADD CONSTRAINT `fk_pjur_persona` FOREIGN KEY (`fk_persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  ADD CONSTRAINT `fk_pnat_persona` FOREIGN KEY (`fk_persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `postulantes_cv`
--
ALTER TABLE `postulantes_cv`
  ADD CONSTRAINT `fk_postulante_conv` FOREIGN KEY (`fk_convocatoria_id`) REFERENCES `convocatorias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `roles_permisos`
--
ALTER TABLE `roles_permisos`
  ADD CONSTRAINT `fk_rp_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  ADD CONSTRAINT `fk_seg_area` FOREIGN KEY (`fk_area_id`) REFERENCES `areas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_seg_tramite` FOREIGN KEY (`fk_tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_seg_usuario` FOREIGN KEY (`fk_usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `tramites`
--
ALTER TABLE `tramites`
  ADD CONSTRAINT `fk_tram_area` FOREIGN KEY (`fk_area_actual_id`) REFERENCES `areas` (`id`),
  ADD CONSTRAINT `fk_tram_persona` FOREIGN KEY (`fk_ciudadano_id`) REFERENCES `personas` (`id`),
  ADD CONSTRAINT `fk_tram_tipo` FOREIGN KEY (`fk_tipo_tramite_id`) REFERENCES `tipo_tramites` (`id`),
  ADD CONSTRAINT `fk_tram_usr_asig` FOREIGN KEY (`fk_usuario_asignado_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tram_usr_reg` FOREIGN KEY (`fk_usuario_registro_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `tramite_areas`
--
ALTER TABLE `tramite_areas`
  ADD CONSTRAINT `fk_ta_area` FOREIGN KEY (`fk_area_id`) REFERENCES `areas` (`id`),
  ADD CONSTRAINT `fk_ta_tramite` FOREIGN KEY (`fk_tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ta_usuario` FOREIGN KEY (`fk_usuario_derivo_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usr_area` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_usr_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
