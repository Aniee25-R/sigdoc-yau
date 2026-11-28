# INFORME TÉCNICO DEL PROYECTO FINAL
## SIGDOC-YAU v2.0 — Sistema Automatizado de Gestión Documental y Selección de Currículos mediante Machine Learning

**Entidad:** Municipalidad Provincial de Yau  
**Tema:** Implementación de un sistema automatizado de gestión documental y selección de currículos mediante Machine Learning en una municipalidad  
**Curso:** Taller de Desarrollo de Aplicaciones con Machine Learning  
**Versión del Sistema:** SIGDOC-YAU v2.0  

---

## 1. Resumen Ejecutivo

**SIGDOC-YAU** es una plataforma web institucional diseñada para modernizar la gestión administrativa de la **Municipalidad Provincial de Yau**. Combina una arquitectura web **MVC en PHP 8** con un **microservicio independiente de Inteligencia Artificial en Python (Flask + Scikit-Learn)** y una base de datos relacional **MySQL/MariaDB**.

El sistema resuelve dos necesidades críticas de la gestión municipal moderna:
1. **Gestión Documental y Priorización Inteligente de Trámites:** digitaliza el ciclo de vida completo de los expedientes, clasifica automáticamente su urgencia mediante Machine Learning, estima días de atención, detecta cuellos de botella por área y notifica en tiempo real a los ciudadanos sobre el estado de sus solicitudes.
2. **Selección Automatizada de Currículos (CVs) con NLP:** evalúa y rankea postulantes a convocatorias municipales usando procesamiento de lenguaje natural (**TF-IDF + Similitud del Coseno**) junto con experiencia laboral y nivel educativo, ofreciendo puntuaciones objetivas, auditables y libres de sesgos.

---

## 2. Planteamiento del Problema y Justificación

### 2.1 Situación Problemática
La Municipalidad Provincial de Yau presenta ineficiencias operativas originadas por la gestión manual de trámites administrativos y expedientes físicos:
- Largas colas y tiempos elevados de espera para los ciudadanos.
- Errores frecuentes en el registro, clasificación y derivación de documentos entre áreas.
- Falta de transparencia e incertidumbre ciudadana respecto al estado actual de cada solicitud.
- Ausencia de analítica de datos que permita detectar **cuellos de botella** o áreas saturadas.
- Procesos manuales y subjetivos en la revisión inicial de currículos para convocatorias municipales.

### 2.2 Justificación
La implementación de **SIGDOC-YAU** permite:
- **Eficiencia operativa:** automatización del flujo documental y reducción estimada de hasta un 60% en tiempos de espera.
- **Toma de decisiones basada en datos:** identificación inmediata de áreas críticas y alertas tempranas antes del vencimiento de plazos.
- **Transparencia y mérito:** trazabilidad total para el ciudadano y evaluación objetiva de postulantes mediante algoritmos explicables.
- **Responsabilidad ambiental y SST:** reducción drástica del uso de papel y tinta (enfoque *Cero Papel*), además de disminuir la sobrecarga operativa y estrés laboral del personal de Mesa de Partes mediante interfaces ergonómicas y priorización automatizada.

---

## 3. Objetivos

### 3.1 Objetivo General
Implementar un sistema web automatizado e inteligente (**SIGDOC-YAU**) que emplee técnicas de Machine Learning y Procesamiento de Lenguaje Natural (NLP) para optimizar la gestión documental, priorizar trámites críticos, emitir alertas ciudadanas en tiempo real y automatizar la selección de currículos en la Municipalidad Provincial de Yau.

### 3.2 Objetivos Específicos
1. Digitalizar el registro, derivación, observación y finalización de trámites administrativos respetando los flujos establecidos de la municipalidad.
2. Integrar modelos de Machine Learning (Random Forest, Gradient Boosting y Regresión Logística) para priorizar trámites críticos, predecir tiempos de resolución y alertar sobre posibles retrasos.
3. Implementar un panel de analítica de **cuellos de botella y áreas críticas** para apoyar la gestión de Alcaldía y Jefaturas de Área.
4. Desarrollar un portal de consulta ciudadana y un sistema de alertas en tiempo real que brinden transparencia total sin necesidad de trámites presenciales.
5. Implementar un módulo de **Selección de Currículos con ML (TF-IDF + Similitud del Coseno)** que rankee candidatos de manera transparente y auditable.
6. Garantizar la seguridad de la información, trazabilidad (auditoría) y cumplimiento normativo peruano (Ley N° 29733 y Ley N° 27806).

---

## 4. Cumplimiento de las Condiciones del Caso Práctico

| Condición del Caso Práctico | Solución Implementada en SIGDOC-YAU |
|---|---|
| **Escalabilidad aprovechando infraestructura existente** | Desarrollado en PHP 8 nativo y MySQL/MariaDB (compatible con servidores locales tipo XAMPP/Apache sin costos de licencias) y microservicio ML desacoplado en Python Flask que puede escalar independientemente. |
| **Adaptación a los flujos de trabajo municipales** | Modela los roles reales de la municipalidad: *Mesa de Partes → Secretaría General → Alcaldía / Jefes de Área → Personal Administrativo → Ciudadano*, manteniendo estados formales (`PENDIENTE`, `EN_REVISION`, `DERIVADO`, `OBSERVADO`, `APROBADO`, `FINALIZADO`). |
| **Protección de datos y transparencia pública** | Contraseñas cifradas con `bcrypt`, consultas preparadas PDO (protección contra SQL Injection), control de acceso por roles (RBAC), registro de auditoría completa con IP y cambios antes/después, integridad documental con `SHA-256`, consulta pública transparente y avisos de cumplimiento de la **Ley N° 29733**. |

---

## 5. Arquitectura del Sistema

El sistema utiliza una **Arquitectura en Capas + Patrón MVC** integrada con un **Microservicio REST de Machine Learning**:

```text
+-----------------------------------------------------------------------+
|                       CAPA DE PRESENTACIÓN                            |
|   HTML5 · CSS3 (Design System SIGDOC-YAU) · Bootstrap 5 · Chart.js    |
|   Panel Interno Administrativo  |  Portal de Consulta Pública         |
+-----------------------------------------------------------------------+
                                   |
                                   v
+-----------------------------------------------------------------------+
|                    CAPA DE APLICACIÓN (PHP 8 MVC)                     |
|  Front Controller (index.php) -> Router -> Controladores -> Servicios |
|  Auth · Dashboard · Trámites · Currículos ML · Ciudadanos · Reportes  |
+-----------------------------------+-----------------------------------+
                                    |
                 +------------------+------------------+
                 |                                     |
                 v                                     v
+-----------------------------------+   +-------------------------------+
|        CAPA DE DATOS (MySQL)      |   |   MICROSERVICIO IA (Python)   |
|  Base de datos: sigedpat          |   |   API REST Flask (:5000)      |
|  - usuarios, roles, permisos      |   |   Autenticación X-API-Key     |
|  - personas (natural/jurídica)    |   |   - Random Forest (Prioridad) |
|  - tramites, seguimiento, docs    |   |   - Gradient Boosting (Tiempo)|
|  - notificaciones, auditoria      |   |   - Logistic Reg. (Retrasos)  |
|  - convocatorias, postulantes_cv  |   |   - TF-IDF + Cosine (CVs NLP) |
+-----------------------------------+   +-------------------------------+
```

### Arquitectura de Resiliencia (Fallback Automático)
El servicio `MlIntegratorService.php` se comunica vía HTTP/JSON (`cURL`) con la API de Flask. Si en algún momento el microservicio Python se encuentra fuera de línea, el sistema activa automáticamente reglas de respaldo en PHP para garantizar **continuidad operativa del 100%** sin interrumpir la atención ciudadana.

---

## 6. Tecnologías y Herramientas Utilizadas

| Capa | Tecnología | Propósito |
|---|---|---|
| **Backend Web** | PHP 8 (MVC propio + PDO) | Lógica de negocio, enrutamiento, seguridad y sesiones |
| **Frontend** | HTML5, CSS3, Bootstrap 5, JS, Chart.js, SweetAlert2 | Interfaz moderna estilo SaaS (Índigo/Violeta + Blanco), gráficos interactivos |
| **Base de Datos** | MySQL / MariaDB (InnoDB, `utf8mb4`) | Persistencia relacional con transacciones ACID y vistas SQL |
| **Motor ML / IA** | Python 3, Flask, Flask-CORS, Scikit-Learn, Pandas, NumPy, Joblib | Microservicio REST de predicción, NLP y reentrenamiento |
| **Documentos** | `phpoffice/phpword`, `ZipArchive`, `SHA-256` | Manejo de archivos adjuntos, lectura de DOCX/TXT y verificación de integridad |
| **Servidor Local** | Apache (XAMPP) con `mod_rewrite` (`.htaccess`) | Despliegue y enrutamiento limpio de URLs |

---

## 7. Módulos Funcionales del Sistema

### 7.1 Autenticación, Roles y Permisos (RBAC)
El sistema segmenta menús y capacidades según 7 roles municipales:
- **Administrador:** control total, usuarios, roles, auditoría, configuración y modelos ML.
- **Alcaldía:** dashboard ejecutivo, reportes, consulta de trámites y selección de CVs.
- **Secretaría General:** supervisión, derivación de trámites, reportes y selección de CVs.
- **Mesa de Partes:** registro de expedientes, digitalización de documentos y registro de ciudadanos.
- **Jefe de Área:** administración de expedientes de su unidad, asignación de personal y evaluación de CVs.
- **Personal Administrativo:** atención de expedientes asignados, observaciones y finalización.
- **Ciudadano:** seguimiento de sus trámites y notificaciones.

### 7.2 Dashboard y Análisis de Cuellos de Botella
Incluye indicadores clave (KPIs) en tiempo real, gráficos interactivos y una tabla dedicada de **Análisis de Cuellos de Botella y Áreas Críticas**, la cual calcula por cada área municipal:
- Cantidad de trámites pendientes frente al total histórico.
- Trámites clasificados con prioridad **ALTA** por IA.
- Número de alertas de retraso activas.
- Demora promedio en días y porcentaje de saturación visual.
- Diagnóstico automático: **Cuello de Botella**, **Carga Moderada** o **Flujo Óptimo**.

### 7.3 Gestión Documental y de Trámites
- Generación automática de código único de expediente (`EXP-YYYY-NNNN`).
- Registro de tipo de trámite según TUPA, área responsable, complejidad y urgencia.
- Clasificación automática inmediata mediante los modelos ML.
- Flujo completo: derivación entre áreas, asignación a personal técnico, registro de observaciones con notificación al ciudadano y cierre/resolución final.
- Subida de documentos digitales con verificación de integridad criptográfica (**SHA-256**).

### 7.4 Selección Inteligente de Currículos (CVs) con Machine Learning
Módulo dedicado a convocatorias laborales municipales (`CAS`):
- **Gestión de Convocatorias:** creación de puestos con área solicitante, vacantes, nivel educativo mínimo, experiencia mínima y palabras clave de competencias.
- **Evaluación Automática de Postulantes:** permite ingresar perfil/habilidades y adjuntar el CV (`.pdf`, `.docx`, `.txt`; el sistema extrae texto automáticamente de `.docx` y `.txt`).
- **Ranking Automatizado por IA:** ordena candidatos de mayor a menor puntaje (`0–100%`) y los clasifica en `ALTAMENTE_APTO`, `APTO`, `EN_EVALUACION` o `NO_APTO`.
- **IA Explicable (Transparencia):** cada postulante incluye un botón de *Análisis* que detalla el porcentaje de similitud NLP, coincidencia de competencias, cumplimiento de experiencia y formación, evitando cajas negras en concursos públicos.

### 7.5 Sistema de Alertas y Portal Ciudadano en Tiempo Real
- **Alertas internas:** campana de notificaciones en tiempo real para derivaciones, asignaciones, prioridades críticas y riesgos de retraso.
- **Portal de Consulta Pública (`/Muni-IA/consulta`):** acceso abierto sin contraseña buscando por N° de Expediente o DNI/RUC. Muestra:
  - Barra de progreso visual de etapas del expediente.
  - Prioridad y tiempo estimado de atención calculado por IA.
  - **Alertas ciudadanas dinámicas** (aviso rojo si el trámite fue observado, aviso ámbar preventivo si hay riesgo de retraso, aviso verde al concluirse).
  - Línea de tiempo con los últimos movimientos registrados.

### 7.6 Reportes, Auditoría y Configuración
- **Reportes:** trámites por fechas/áreas, tiempos promedio de atención con semaforización, métricas de rendimiento de modelos ML y exportación a **CSV y Excel**.
- **Auditoría:** bitácora completa de operaciones críticas (`LOGIN`, `CREAR`, `ACTUALIZAR`, `ELIMINAR`, `REENTRENAR_ML`) con niveles `INFO`, `WARNING`, `ERROR` y comparación JSON de datos anteriores y nuevos.
- **Configuración:** administración centralizada de umbrales de IA, seguridad de sesión, correo SMTP y copias de seguridad.

---

## 8. Modelos de Machine Learning e Inteligencia Artificial

El microservicio en Python (`ml/api/app.py`) integra **4 modelos inteligentes**:

| # | Modelo | Algoritmo | Función Principal | Variables / Entrada | Salida |
|---|---|---|---|---|---|
| 1 | **Clasificador de Prioridad** | `RandomForestClassifier` | Determina la urgencia del trámite al ingresar | Tipo de trámite, área, complejidad, hora/día de ingreso, urgencia declarada, documentos adjuntos, tipo ciudadano | `ALTA`, `MEDIA` o `BAJA` + nivel de confianza |
| 2 | **Estimador de Tiempo** | `GradientBoostingRegressor` | Predice los días aproximados de resolución | Tipo de trámite, complejidad, área, tipo ciudadano, documentos adjuntos | Días/horas estimadas de atención |
| 3 | **Detector de Retrasos** | `LogisticRegression` | Identifica trámites en curso con riesgo de demora | Días transcurridos, tiempo estimado, número de observaciones, reasignaciones | Probabilidad de retraso (`0–1`) + alerta preventiva |
| 4 | **Evaluador de Currículos** | `TfidfVectorizer` + `cosine_similarity` + Scoring ponderado | Calcula afinidad entre CV y convocatoria municipal | Requisitos del puesto, habilidades/texto del CV, años de experiencia, nivel educativo | Puntaje `0–100%`, categoría de aptitud, competencias coincidentes y explicación |

### Fórmula de Evaluación de Currículos (NLP + Reglas Transparentes)
$$\text{Puntaje ML} = 0.55 \times \text{Similitud\_NLP\_TFIDF} + 0.25 \times \text{Score\_Experiencia} + 0.20 \times \text{Score\_Formación}$$

### Endpoints REST del Microservicio ML (`http://localhost:5000/api/v1`)
Todos los endpoints están protegidos mediante cabecera `X-API-Key`:
- `POST /api/v1/predict/prioridad` — Clasificación de prioridad del trámite.
- `POST /api/v1/predict/tiempo` — Predicción del tiempo estimado de resolución.
- `POST /api/v1/predict/retraso` — Detección de riesgo de retraso.
- `POST /api/v1/curriculos/evaluar` — Evaluación y scoring NLP de currículos.
- `POST /api/v1/train` — Reentrenamiento automatizado de los modelos supervisados.
- `GET /api/v1/health` — Verificación del estado de salud del microservicio y modelos cargados.

---

## 9. Diseño de la Base de Datos (`sigedpat`)

La base de datos relacional normalizada (3FN) cuenta con **16 tablas y 1 vista**:
- **Seguridad y Organización:** `usuarios`, `roles`, `permisos`, `roles_permisos`, `areas`, `configuraciones`, `auditoria`.
- **Ciudadanos (normalizado):** `personas`, `personas_naturales`, `personas_juridicas` y la vista unificada `ciudadanos`.
- **Gestión Documental:** `tipo_tramites` (catálogo TUPA), `tramites`, `tramite_areas`, `seguimiento`, `documentos`, `notificaciones`.
- **Inteligencia Artificial:** `ml_modelos`, `ml_predicciones`.
- **Selección de Currículos (ML):** `convocatorias`, `postulantes_cv`.

---

## 10. Credenciales de Acceso para Demostración (Municipalidad Provincial de Yau)

Contraseña general de entorno de pruebas: **`Yau2026!`**

| Rol | Nombre | Área | Correo Institucional |
|---|---|---|---|
| **Administrador** | Ricardo Alonso Salazar Chávez | Administración | `admin@muniyau.gob.pe` |
| **Alcaldía** | Patricia Elena Huamán Quispe | Alcaldía | `alcaldia@muniyau.gob.pe` |
| **Secretaría General** | Fernando José Cárdenas Vega | Secretaría General | `secretaria@muniyau.gob.pe` |
| **Mesa de Partes** | Milagros Sofía Torres Paredes | Mesa de Partes | `mesapartes@muniyau.gob.pe` |
| **Jefe de Área** | Luis Alberto Navarro Ríos | Rentas | `jefe.rentas@muniyau.gob.pe` |
| **Jefe de Área** | Claudia Vanessa Morales León | Desarrollo Urbano | `jefe.urbano@muniyau.gob.pe` |
| **Jefe de Área** | Héctor Daniel Vargas Silva | Servicios Públicos | `jefe.servicios@muniyau.gob.pe` |
| **Personal Administrativo** | Gabriela Lucía Flores Castillo | Rentas | `asistente.rentas@muniyau.gob.pe` |
| **Personal Administrativo** | Kevin Mauricio Delgado Cruz | Desarrollo Urbano | `asistente.urbano@muniyau.gob.pe` |

- **Acceso al sistema:** `http://localhost/Muni-IA`
- **Portal Ciudadano público:** `http://localhost/Muni-IA/consulta` (expedientes de ejemplo: `EXP-2026-0007` con alerta de retraso IA, `EXP-2026-0008` observado, `EXP-2026-0001` finalizado).

---

## 11. Conclusiones y Recomendaciones

### Conclusiones
1. **SIGDOC-YAU** demuestra que es viable modernizar la gestión documental municipal aprovechando infraestructura accesible (PHP + MySQL) acoplada a un motor especializado de Machine Learning en Python.
2. La incorporación de modelos supervisados (Random Forest, Gradient Boosting y Regresión Logística) permite priorizar expedientes críticos y anticipar cuellos de botella en áreas de alta demanda como Desarrollo Urbano y Rentas.
3. El módulo de **Selección de Currículos con NLP (TF-IDF + Similitud del Coseno)** agiliza el filtrado inicial de postulantes y aporta transparencia auditable al proceso de contratación pública.
4. El portal de consulta ciudadana y las alertas en tiempo real eliminan la necesidad de desplazamientos presenciales innecesarios, mejorando la confianza institucional y reduciendo el impacto ambiental por consumo de papel.

### Recomendaciones
1. Integrar firma digital oficial (RENIEC / Certificado Digital) para resoluciones y constancias emitidas en línea.
2. Conectar un servidor SMTP institucional o pasarela SMS/WhatsApp para ampliar el alcance de las alertas ciudadanas fuera del portal web.
3. Programar reentrenamientos periódicos (mensuales o trimestrales) con los trámites reales acumulados de la Municipalidad Provincial de Yau para incrementar continuamente la precisión predictiva de los modelos.
4. Incorporar extracción OCR automatizada para currículos escaneados en PDF e integrar pruebas de carga antes del despliegue en producción.
