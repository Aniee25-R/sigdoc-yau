-- ============================================================
-- SIGDOC-YAU v2.0 — Migración de Adaptación y Módulo de Currículos ML
-- Municipalidad Provincial de Yau
-- ============================================================

-- 1. Actualizar nombre de entidad / sistema en configuraciones si existen
UPDATE configuraciones
SET valor = 'SIGDOC-YAU — Municipalidad Provincial de Yau'
WHERE clave IN ('APP_NAME', 'NOMBRE_SISTEMA', 'ENTIDAD_NOMBRE');

-- 2. Tabla de Convocatorias Municipales
CREATE TABLE IF NOT EXISTS convocatorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    titulo VARCHAR(180) NOT NULL,
    fk_area_id INT NULL,
    requisitos TEXT NOT NULL,
    experiencia_min INT NOT NULL DEFAULT 1,
    nivel_requerido ENUM('SECUNDARIA','TECNICO','BACHILLER','TITULADO','MAESTRIA') NOT NULL DEFAULT 'TECNICO',
    vacantes INT NOT NULL DEFAULT 1,
    estado ENUM('ACTIVA','CERRADA') NOT NULL DEFAULT 'ACTIVA',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla de Postulantes y Evaluación de CVs con Machine Learning (TF-IDF + Coseno)
CREATE TABLE IF NOT EXISTS postulantes_cv (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fk_convocatoria_id INT NOT NULL,
    nombres_completos VARCHAR(180) NOT NULL,
    dni VARCHAR(15) NOT NULL,
    email VARCHAR(150) NULL,
    telefono VARCHAR(20) NULL,
    nivel_educativo ENUM('SECUNDARIA','TECNICO','BACHILLER','TITULADO','MAESTRIA') NOT NULL DEFAULT 'TECNICO',
    anios_experiencia DECIMAL(4,1) NOT NULL DEFAULT 0,
    habilidades TEXT NOT NULL,
    resumen_cv TEXT NULL,
    archivo_cv VARCHAR(255) NULL,
    puntaje_ml DECIMAL(5,1) NOT NULL DEFAULT 0,
    similitud_texto DECIMAL(5,1) NOT NULL DEFAULT 0,
    categoria_ml ENUM('ALTAMENTE_APTO','APTO','EN_EVALUACION','NO_APTO') NOT NULL DEFAULT 'EN_EVALUACION',
    habilidades_coincidentes TEXT NULL,
    explicacion_ml TEXT NULL,
    modelo_version VARCHAR(60) DEFAULT 'tfidf-cosine-v1.0',
    estado_seleccion ENUM('EVALUADO','PRESELECCIONADO','ENTREVISTA','SELECCIONADO','DESCARTADO') NOT NULL DEFAULT 'EVALUADO',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_postulante_conv FOREIGN KEY (fk_convocatoria_id) REFERENCES convocatorias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
