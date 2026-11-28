<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Services\MlIntegratorService;

class CurriculoController extends Controller {

    public function index(): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $this->ensureSchema($db);

        $convocatorias = $db->query("
            SELECT c.*, a.nombre AS area_nombre,
                   (SELECT COUNT(*) FROM postulantes_cv p WHERE p.fk_convocatoria_id = c.id) AS total_postulantes
            FROM convocatorias c
            LEFT JOIN areas a ON a.id = c.fk_area_id
            ORDER BY c.estado ASC, c.created_at DESC
        ")->fetchAll();

        $areas = $db->query("SELECT id, nombre FROM areas WHERE estado = 1 ORDER BY nombre ASC")->fetchAll();

        $selectedConvId = (int)($this->request->input('convocatoria_id') ?? 0);
        if ($selectedConvId === 0 && !empty($convocatorias)) {
            $selectedConvId = (int)$convocatorias[0]['id'];
        }

        $selectedConv = null;
        foreach ($convocatorias as $c) {
            if ((int)$c['id'] === $selectedConvId) {
                $selectedConv = $c;
                break;
            }
        }

        if ($selectedConvId > 0) {
            $stmt = $db->prepare("
                SELECT p.*, c.titulo AS convocatoria_titulo
                FROM postulantes_cv p
                JOIN convocatorias c ON c.id = p.fk_convocatoria_id
                WHERE p.fk_convocatoria_id = ?
                ORDER BY p.puntaje_ml DESC, p.anios_experiencia DESC
            ");
            $stmt->execute([$selectedConvId]);
            $postulantes = $stmt->fetchAll();
        } else {
            $postulantes = [];
        }

        // KPIs globales del módulo
        $kpis = $db->query("
            SELECT
                (SELECT COUNT(*) FROM convocatorias WHERE estado = 'ACTIVA') AS convocatorias_activas,
                COUNT(*) AS total_cvs,
                SUM(CASE WHEN categoria_ml = 'ALTAMENTE_APTO' THEN 1 ELSE 0 END) AS altamente_aptos,
                ROUND(COALESCE(AVG(puntaje_ml), 0), 1) AS afinidad_promedio
            FROM postulantes_cv
        ")->fetch();

        $titulo = 'Selección de Currículos (IA)';
        $this->view('curriculos/index', compact(
            'titulo', 'convocatorias', 'areas', 'selectedConv', 'selectedConvId', 'postulantes', 'kpis'
        ));
    }

    public function storeConvocatoria(): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $this->ensureSchema($db);

        $titulo = trim((string)$this->request->input('titulo', ''));
        $areaId = (int)$this->request->input('fk_area_id', 1);
        $requisitos = trim((string)$this->request->input('requisitos', ''));
        $experienciaMin = max(0, (int)$this->request->input('experiencia_min', 1));
        $nivelRequerido = strtoupper(trim((string)$this->request->input('nivel_requerido', 'TECNICO')));
        $vacantes = max(1, (int)$this->request->input('vacantes', 1));

        if ($titulo === '' || $requisitos === '') {
            Session::setFlash('error', 'Completa el título del puesto y las competencias clave requeridas.');
            $this->redirect('/Muni-IA/curriculos');
        }

        $codigo = 'CAS-' . date('Y') . '-' . str_pad((string)random_int(100, 999), 3, '0', STR_PAD_LEFT);

        $stmt = $db->prepare("
            INSERT INTO convocatorias (codigo, titulo, fk_area_id, requisitos, experiencia_min, nivel_requerido, vacantes, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'ACTIVA')
        ");
        $stmt->execute([$codigo, $titulo, $areaId ?: null, $requisitos, $experienciaMin, $nivelRequerido, $vacantes]);
        $newId = (int)$db->lastInsertId();

        Session::setFlash('success', "Convocatoria {$codigo} creada correctamente.");
        $this->redirect('/Muni-IA/curriculos?convocatoria_id=' . $newId);
    }

    public function storePostulante(): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $this->ensureSchema($db);

        $convId = (int)$this->request->input('fk_convocatoria_id', 0);
        $nombres = trim((string)$this->request->input('nombres_completos', ''));
        $dni = trim((string)$this->request->input('dni', ''));
        $email = trim((string)$this->request->input('email', ''));
        $telefono = trim((string)$this->request->input('telefono', ''));
        $nivelEdu = strtoupper(trim((string)$this->request->input('nivel_educativo', 'TECNICO')));
        $aniosExp = max(0, (float)$this->request->input('anios_experiencia', 0));
        $habilidades = trim((string)$this->request->input('habilidades', ''));
        $resumen = trim((string)$this->request->input('resumen_cv', ''));

        if ($convId <= 0 || $nombres === '' || $dni === '') {
            Session::setFlash('error', 'Selecciona una convocatoria e ingresa los datos del postulante.');
            $this->redirect('/Muni-IA/curriculos?convocatoria_id=' . $convId);
        }

        $stmtConv = $db->prepare("SELECT * FROM convocatorias WHERE id = ?");
        $stmtConv->execute([$convId]);
        $conv = $stmtConv->fetch();

        if (!$conv) {
            Session::setFlash('error', 'Convocatoria no encontrada.');
            $this->redirect('/Muni-IA/curriculos');
        }

        // Subida opcional del archivo CV y extracción de texto para potenciar NLP
        $archivoCv = null;
        $textoExtraido = '';
        if (!empty($_FILES['archivo_cv']['name']) && $_FILES['archivo_cv']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['archivo_cv']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'doc', 'docx', 'txt'], true)) {
                $uploadDir = __DIR__ . '/../../public/uploads/curriculos';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $safeName = 'CV_' . preg_replace('/[^0-9A-Za-z]/', '', $dni) . '_' . time() . '.' . $ext;
                $dest = $uploadDir . '/' . $safeName;
                if (move_uploaded_file($_FILES['archivo_cv']['tmp_name'], $dest)) {
                    $archivoCv = 'public/uploads/curriculos/' . $safeName;
                    $textoExtraido = $this->extraerTextoArchivo($dest, $ext);
                }
            }
        }

        $resumenCompleto = trim($resumen . ' ' . $textoExtraido);

        // Evaluar con ML (Flask TF-IDF o fallback PHP)
        $ml = new MlIntegratorService();
        $eval = $ml->evaluarCurriculo($conv, [
            'habilidades'       => $habilidades,
            'resumen_cv'        => $resumenCompleto,
            'anios_experiencia' => $aniosExp,
            'nivel_educativo'   => $nivelEdu,
        ]);

        $stmt = $db->prepare("
            INSERT INTO postulantes_cv
            (fk_convocatoria_id, nombres_completos, dni, email, telefono, nivel_educativo,
             anios_experiencia, habilidades, resumen_cv, archivo_cv, puntaje_ml, similitud_texto,
             categoria_ml, habilidades_coincidentes, explicacion_ml, modelo_version, estado_seleccion)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'EVALUADO')
        ");
        $stmt->execute([
            $convId,
            $nombres,
            $dni,
            $email ?: null,
            $telefono ?: null,
            $nivelEdu,
            $aniosExp,
            $habilidades,
            $resumen ?: mb_substr($textoExtraido, 0, 1200),
            $archivoCv,
            $eval['puntaje_ml'] ?? 0,
            $eval['similitud_texto'] ?? 0,
            $eval['categoria'] ?? 'EN_EVALUACION',
            json_encode($eval['habilidades_coincidentes'] ?? [], JSON_UNESCAPED_UNICODE),
            $eval['explicacion'] ?? '',
            $eval['modelo_version'] ?? 'tfidf-cosine-v1.0',
        ]);

        Session::setFlash('success', "CV de {$nombres} evaluado por IA con puntaje {$eval['puntaje_ml']}% ({$eval['categoria']}).");
        $this->redirect('/Muni-IA/curriculos?convocatoria_id=' . $convId);
    }

    public function cambiarEstado(array $params): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $id = (int)($params['id'] ?? 0);
        $estado = strtoupper(trim((string)$this->request->input('estado_seleccion', 'EVALUADO')));
        $convId = (int)$this->request->input('convocatoria_id', 0);

        $permitidos = ['EVALUADO', 'PRESELECCIONADO', 'ENTREVISTA', 'SELECCIONADO', 'DESCARTADO'];
        if ($id > 0 && in_array($estado, $permitidos, true)) {
            $stmt = $db->prepare("UPDATE postulantes_cv SET estado_seleccion = ? WHERE id = ?");
            $stmt->execute([$estado, $id]);
            Session::setFlash('success', "Estado del postulante actualizado a {$estado}.");
        }
        $this->redirect('/Muni-IA/curriculos' . ($convId ? '?convocatoria_id=' . $convId : ''));
    }

    public function reevaluar(array $params): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $id = (int)($params['id'] ?? 0);

        $stmt = $db->prepare("SELECT * FROM postulantes_cv WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch();

        if (!$post) {
            Session::setFlash('error', 'Postulante no encontrado.');
            $this->redirect('/Muni-IA/curriculos');
        }

        $stmtConv = $db->prepare("SELECT * FROM convocatorias WHERE id = ?");
        $stmtConv->execute([$post['fk_convocatoria_id']]);
        $conv = $stmtConv->fetch();

        $ml = new MlIntegratorService();
        $eval = $ml->evaluarCurriculo($conv ?: [], $post);

        $upd = $db->prepare("
            UPDATE postulantes_cv
            SET puntaje_ml = ?, similitud_texto = ?, categoria_ml = ?,
                habilidades_coincidentes = ?, explicacion_ml = ?, modelo_version = ?
            WHERE id = ?
        ");
        $upd->execute([
            $eval['puntaje_ml'] ?? 0,
            $eval['similitud_texto'] ?? 0,
            $eval['categoria'] ?? 'EN_EVALUACION',
            json_encode($eval['habilidades_coincidentes'] ?? [], JSON_UNESCAPED_UNICODE),
            $eval['explicacion'] ?? '',
            $eval['modelo_version'] ?? 'tfidf-cosine-v1.0',
            $id,
        ]);

        Session::setFlash('success', "CV reevaluado con IA ({$eval['modelo_version']}): {$eval['puntaje_ml']}%.");
        $this->redirect('/Muni-IA/curriculos?convocatoria_id=' . $post['fk_convocatoria_id']);
    }

    public function eliminarPostulante(array $params): void {
        $this->requireRole(['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA']);
        $db = Database::getInstance();
        $id = (int)($params['id'] ?? 0);
        $convId = (int)$this->request->input('convocatoria_id', 0);

        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM postulantes_cv WHERE id = ?");
            $stmt->execute([$id]);
            Session::setFlash('success', 'Registro del postulante eliminado.');
        }
        $this->redirect('/Muni-IA/curriculos' . ($convId ? '?convocatoria_id=' . $convId : ''));
    }

    private function extraerTextoArchivo(string $path, string $ext): string {
        try {
            if ($ext === 'txt') {
                return mb_substr((string)@file_get_contents($path), 0, 4000);
            }
            if ($ext === 'docx' && class_exists(\ZipArchive::class)) {
                $zip = new \ZipArchive();
                if ($zip->open($path) === true) {
                    $xml = $zip->getFromName('word/document.xml');
                    $zip->close();
                    if ($xml) {
                        return mb_substr(trim(strip_tags($xml)), 0, 4000);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Si no se puede extraer texto, se usa el resumen y habilidades ingresados
        }
        return '';
    }

    /**
     * Auto-inicializa las tablas del módulo de Selección de Currículos con ML y datos de ejemplo
     */
    private function ensureSchema(Database $db): void {
        $db->getConnection()->exec("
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $db->getConnection()->exec("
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $count = (int)$db->query("SELECT COUNT(*) FROM convocatorias")->fetchColumn();
        if ($count === 0) {
            $db->getConnection()->exec("
                INSERT INTO convocatorias (codigo, titulo, fk_area_id, requisitos, experiencia_min, nivel_requerido, vacantes, estado) VALUES
                ('CAS-2026-001', 'Especialista en Gestión Documental y Mesa de Partes Digital', 1, 'gestion documental, mesa de partes, ley 27444, archivo digital, atencion al ciudadano, ofimatica, tramites municipales', 2, 'BACHILLER', 2, 'ACTIVA'),
                ('CAS-2026-002', 'Analista de Sistemas y Ciencia de Datos Municipal', 10, 'python, machine learning, php, mysql, analisis de datos, power bi, desarrollo web, seguridad informatica', 2, 'TITULADO', 1, 'ACTIVA'),
                ('CAS-2026-003', 'Técnico Administrativo de Rentas y Tributación', 4, 'tributacion municipal, rentas, excel avanzado, siaf, cobranza coactiva, atencion al contribuyente', 1, 'TECNICO', 2, 'ACTIVA')
            ");

            $convs = $db->query("SELECT id, codigo FROM convocatorias ORDER BY id ASC")->fetchAll();
            $c1 = $convs[0]['id'] ?? 1;
            $c2 = $convs[1]['id'] ?? $c1;
            $c3 = $convs[2]['id'] ?? $c1;

            $stmtSeed = $db->prepare("
                INSERT INTO postulantes_cv
                (fk_convocatoria_id, nombres_completos, dni, email, telefono, nivel_educativo, anios_experiencia,
                 habilidades, resumen_cv, puntaje_ml, similitud_texto, categoria_ml, habilidades_coincidentes, explicacion_ml, modelo_version, estado_seleccion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $seeds = [
                [$c1, 'Lucía Fernanda Quispe Vargas', '71829340', 'lquispe@correo.pe', '987112233', 'TITULADO', 4.0,
                 'gestion documental, mesa de partes, ley 27444, archivo digital, atencion al ciudadano, ofimatica',
                 'Administradora con 4 años de experiencia liderando Mesa de Partes y digitalización de expedientes bajo la Ley 27444 en municipalidades provinciales.',
                 92.4, 86.2, 'ALTAMENTE_APTO', '["gestion documental","mesa de partes","ley 27444","archivo digital","atencion al ciudadano","ofimatica"]',
                 'Afinidad textual TF-IDF: 86.2% | Experiencia: 4/2 años (100%) | Formación: TITULADO (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'PRESELECCIONADO'],

                [$c1, 'Carlos Eduardo Mendoza Salas', '45671234', 'cmendoza@correo.pe', '991234567', 'BACHILLER', 2.0,
                 'mesa de partes, atencion al ciudadano, ofimatica, tramites municipales',
                 'Bachiller en Administración con 2 años atendiendo expedientes, registro documental y orientación ciudadana.',
                 76.8, 57.8, 'APTO', '["mesa de partes","atencion al ciudadano","ofimatica","tramites municipales"]',
                 'Afinidad textual TF-IDF: 57.8% | Experiencia: 2/2 años (100%) | Formación: BACHILLER (100%). Cumple con la mayoría de requisitos del puesto municipal.', 'tfidf-cosine-v1.0', 'EVALUADO'],

                [$c1, 'Diego Alonso Torres Huamán', '74561298', 'dtorres@correo.pe', '945667788', 'TECNICO', 1.0,
                 'ofimatica, soporte tecnico, atencion al cliente',
                 'Técnico en computación con 1 año de experiencia en atención al público y manejo de hojas de cálculo.',
                 41.5, 21.0, 'NO_APTO', '["ofimatica"]',
                 'Afinidad textual TF-IDF: 21.0% | Experiencia: 1/2 años (50%) | Formación: TECNICO (56.7%). Baja afinidad respecto a las competencias solicitadas.', 'tfidf-cosine-v1.0', 'EVALUADO'],

                [$c2, 'Valeria Sofía Ramos Chávez', '72349811', 'vramos@correo.pe', '976543210', 'MAESTRIA', 3.5,
                 'python, machine learning, php, mysql, analisis de datos, power bi, desarrollo web',
                 'Ingeniera de Sistemas con Maestría en Ciencia de Datos. Implementó modelos predictivos en Scikit-Learn y plataformas web PHP/MySQL para el sector público.',
                 95.1, 91.1, 'ALTAMENTE_APTO', '["python","machine learning","php","mysql","analisis de datos","power bi","desarrollo web"]',
                 'Afinidad textual TF-IDF: 91.1% | Experiencia: 3.5/2 años (100%) | Formación: MAESTRIA (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'ENTREVISTA'],

                [$c2, 'Jorge Luis Paredes Cárdenas', '48129033', 'jparedes@correo.pe', '964223344', 'TITULADO', 2.0,
                 'php, mysql, desarrollo web, analisis de datos',
                 'Ingeniero Informático especializado en aplicaciones web gubernamentales con PHP, bases de datos MySQL y reportería gerencial.',
                 74.2, 53.1, 'APTO', '["php","mysql","desarrollo web","analisis de datos"]',
                 'Afinidad textual TF-IDF: 53.1% | Experiencia: 2/2 años (100%) | Formación: TITULADO (100%). Cumple con la mayoría de requisitos del puesto municipal.', 'tfidf-cosine-v1.0', 'EVALUADO'],

                [$c3, 'Andrea Milagros Flores León', '70991122', 'aflores@correo.pe', '951223399', 'BACHILLER', 2.5,
                 'tributacion municipal, rentas, excel avanzado, siaf, atencion al contribuyente',
                 'Bachiller en Contabilidad con experiencia en recaudación de impuestos municipales, manejo de SIAF y atención a contribuyentes.',
                 89.6, 81.1, 'ALTAMENTE_APTO', '["tributacion municipal","rentas","excel avanzado","siaf","atencion al contribuyente"]',
                 'Afinidad textual TF-IDF: 81.1% | Experiencia: 2.5/1 años (100%) | Formación: BACHILLER (100%). Perfil altamente compatible; recomendado para entrevista prioritaria.', 'tfidf-cosine-v1.0', 'PRESELECCIONADO'],
            ];

            foreach ($seeds as $s) {
                $stmtSeed->execute($s);
            }
        }
    }
}
