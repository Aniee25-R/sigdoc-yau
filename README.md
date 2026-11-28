# SIGDOC-YAU v2.0
### Sistema Automatizado de Gestión Documental y Selección de Currículos mediante Machine Learning — Municipalidad Provincial de Yau

![PHP](https://img.shields.io/badge/PHP-8.x-4f46e5?style=flat-square&logo=php&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.10%2B-7c3aed?style=flat-square&logo=python&logoColor=white)
![Flask](https://img.shields.io/badge/Flask-REST%20API-0f172a?style=flat-square&logo=flask&logoColor=white)
![Scikit-Learn](https://img.shields.io/badge/Scikit--Learn-ML%20%26%20NLP-f59e0b?style=flat-square&logo=scikit-learn&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%2FMariaDB-InnoDB-10b981?style=flat-square&logo=mysql&logoColor=white)

---

## Descripción General

**SIGDOC-YAU** es una plataforma web institucional desarrollada para modernizar la gestión administrativa de la **Municipalidad Provincial de Yau**. Integra una aplicación web **PHP 8 (MVC)** con un **microservicio de Inteligencia Artificial en Python (Flask + Scikit-Learn)** para:

- Digitalizar y automatizar el flujo completo de trámites administrativos municipales.
- Priorizar trámites críticos y predecir tiempos de resolución mediante algoritmos de Machine Learning.
- Detectar **cuellos de botella y áreas críticas** en tiempo real desde el Dashboard.
- Emitir **alertas ciudadanas en tiempo real** a través de un Portal de Consulta Pública transparente.
- Evaluar y rankear postulantes automáticamente en el módulo de **Selección de Currículos (CVs) con NLP (TF-IDF + Similitud del Coseno)**.
- Cumplir con la **Ley N° 29733 (Protección de Datos Personales)** y **Ley N° 27806 (Transparencia Pública)**.

---

## Arquitectura del Sistema

```text
+-----------------------------------------------------------------------+
|                       CAPA DE PRESENTACIÓN                            |
|   HTML5 · CSS3 (Design System SIGDOC-YAU) · Bootstrap 5 · Chart.js    |
|   Panel Interno Administrativo  |  Portal de Consulta Ciudadana       |
+-----------------------------------------------------------------------+
                                   |
                                   v
+-----------------------------------------------------------------------+
|                    CAPA DE APLICACIÓN (PHP 8 MVC)                     |
|  index.php -> Router -> Controllers -> Services (MlIntegratorService) |
|  Auth · Dashboard · Trámites · Currículos ML · Ciudadanos · Reportes  |
+-----------------------------------+-----------------------------------+
                                    |
                 +------------------+------------------+
                 |                                     |
                 v                                     v
+-----------------------------------+   +-------------------------------+
|       BASE DE DATOS (MySQL)       |   |   MICROSERVICIO IA (Python)   |
|  BD: sigedpat (InnoDB, utf8mb4)   |   |   API REST Flask (:5000)      |
|  - usuarios, roles, permisos      |   |   - Random Forest (Prioridad) |
|  - personas (natural/jurídica)    |   |   - Gradient Boosting (Tiempo)|
|  - tramites, seguimiento, docs    |   |   - Logistic Reg. (Retrasos)  |
|  - notificaciones, auditoria      |   |   - TF-IDF + Cosine (CVs NLP) |
|  - convocatorias, postulantes_cv  |   +-------------------------------+
+-----------------------------------+
```

> **Alta disponibilidad (Fallback):** Si el microservicio Python/Flask está apagado, `MlIntegratorService` ejecuta automáticamente reglas locales de respaldo en PHP para no interrumpir la operación municipal.

---

## Módulos Principales

1. **Dashboard Ejecutivo y Cuellos de Botella:** KPIs en tiempo real, evolución mensual, distribución por estado/prioridad ML y diagnóstico de saturación por área (*Cuello de Botella*, *Carga Moderada*, *Flujo Óptimo*).
2. **Gestión de Trámites y Expedientes:** Registro TUPA, código automático de expediente, derivación entre áreas, asignación, observaciones, documentos adjuntos con hash **SHA-256** y finalización.
3. **Selección Inteligente de Currículos (ML / NLP):** Gestión de convocatorias municipales (`CAS`), carga de CVs (PDF/DOCX/TXT con extracción automática de texto en DOCX/TXT), puntuación `0–100%` mediante **TF-IDF + Similitud del Coseno**, ranking automático y modal de **Análisis Explicable de IA**.
4. **Portal Ciudadano en Tiempo Real (`/consulta`):** Consulta pública por N° de Expediente o DNI/RUC con barra visual de progreso, tiempo estimado por IA, alertas ciudadanas e historial de movimientos.
5. **Ciudadanos (Personas Naturales y Jurídicas):** Gestión completa de DNI/RUC, estados activo/inactivo e historial de expedientes.
6. **Reportes, Auditoría y Configuración:** Exportación a CSV/Excel, métricas de los modelos ML, trazabilidad completa de eventos y parámetros del sistema.

---

## Modelos de Machine Learning / NLP

| Modelo | Algoritmo | Endpoint REST (`/api/v1`) | Propósito |
|---|---|---|---|
| **Clasificador de Prioridad** | Random Forest Classifier | `POST /predict/prioridad` | Clasifica trámites en `ALTA`, `MEDIA` o `BAJA` |
| **Estimador de Tiempo** | Gradient Boosting Regressor | `POST /predict/tiempo` | Predice días estimados de resolución |
| **Detector de Retrasos** | Logistic Regression | `POST /predict/retraso` | Calcula probabilidad de retraso y activa alertas |
| **Evaluador de Currículos** | TF-IDF + Cosine Similarity | `POST /curriculos/evaluar` | Evalúa afinidad CV vs. perfil municipal (`0–100%`) |

Endpoints adicionales: `POST /api/v1/train` (reentrenamiento) y `GET /api/v1/health` (estado del servicio).

---

## Instalación y Ejecución Local

### Requisitos
- **XAMPP** (Apache con `mod_rewrite`, PHP 8.x y MySQL/MariaDB)
- **Python 3.10+** con `pip`

### Pasos de configuración

1. **Ubicar el proyecto** en la carpeta del servidor web:
   ```text
   C:\xampp\htdocs\Muni-IA
   ```

2. **Iniciar Apache y MySQL** desde el panel de control de XAMPP.

3. **Crear e importar la base de datos:**
   - En phpMyAdmin crea una base de datos llamada **`sigedpat`** (`utf8mb4_unicode_ci`).
   - Importa `database/sigedpat.sql`.
   - Opcionalmente ejecuta el script de datos iniciales de la Municipalidad Provincial de Yau:
     ```powershell
     cd C:\xampp\htdocs\Muni-IA
     C:\xampp\php\php.exe scripts\poblar_yau.php
     ```
   - Las tablas del módulo de Selección de Currículos (`convocatorias` y `postulantes_cv`) se crean automáticamente al abrir el módulo o importando `database/migration_sigdoc_yau.sql`.

4. **Instalar dependencias Python e iniciar la API de IA:**
   ```powershell
   pip install flask flask-cors scikit-learn pandas numpy joblib imbalanced-learn python-dotenv
   python ml/training/train_pipeline.py
   python -m flask --app ml/api/app.py run --host 0.0.0.0 --port 5000
   ```

5. **Abrir en el navegador:**
   - Panel Administrativo: `http://localhost/Muni-IA`
   - Portal de Consulta Ciudadana: `http://localhost/Muni-IA/consulta`

---

## Credenciales de Prueba (`@muniyau.gob.pe`)

Contraseña para todos los perfiles de demostración: **`Yau2026!`**

| Rol | Correo | Área |
|---|---|---|
| `ADMINISTRADOR` | `admin@muniyau.gob.pe` | Administración |
| `ALCALDIA` | `alcaldia@muniyau.gob.pe` | Alcaldía |
| `SECRETARIA_GENERAL` | `secretaria@muniyau.gob.pe` | Secretaría General |
| `MESA_PARTES` | `mesapartes@muniyau.gob.pe` | Mesa de Partes |
| `JEFE_AREA` | `jefe.rentas@muniyau.gob.pe` | Rentas |
| `JEFE_AREA` | `jefe.urbano@muniyau.gob.pe` | Desarrollo Urbano |
| `PERSONAL_ADMIN` | `asistente.rentas@muniyau.gob.pe` | Rentas |

---

## Documentación Adicional

- Informe técnico completo: [`docs/INFORME_SIGDOC_YAU.md`](docs/INFORME_SIGDOC_YAU.md)
- Migración SQL del módulo de currículos: [`database/migration_sigdoc_yau.sql`](database/migration_sigdoc_yau.sql)

---

*SIGDOC-YAU v2.0 — Municipalidad Provincial de Yau*
