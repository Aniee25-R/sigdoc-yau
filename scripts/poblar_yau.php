<?php
/**
 * Script de renovación completa de datos — SIGDOC-YAU v2.0
 * Municipalidad Provincial de Yau
 *
 * Reemplaza los datos antiguos de prueba por usuarios, ciudadanos,
 * trámites, seguimientos, notificaciones, auditoría y convocatorias/CVs
 * 100% nuevos para la Municipalidad Provincial de Yau.
 *
 * Uso: C:\xampp\php\php.exe scripts\poblar_yau.php
 */

$config = require __DIR__ . '/../config/database.php';

$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

    // 1. Limpiar tablas con datos antiguos
    $tablasLimpiar = [
        'auditoria',
        'notificaciones',
        'seguimiento',
        'ml_predicciones',
        'documentos',
        'tramite_areas',
        'tramites',
        'personas_naturales',
        'personas_juridicas',
        'personas',
        'usuarios',
    ];
    foreach ($tablasLimpiar as $tabla) {
        $pdo->exec("TRUNCATE TABLE `{$tabla}`");
    }

    // Eliminar rol residual de pruebas si existe
    $pdo->exec("DELETE FROM roles_permisos WHERE rol_id = 8");
    $pdo->exec("DELETE FROM roles WHERE id = 8");

    // 2. Actualizar configuraciones del sistema a SIGDOC-YAU y fechas de modelos ML
    $pdo->exec("UPDATE configuraciones SET valor = 'SIGDOC-YAU', updated_at = NOW() WHERE clave = 'SISTEMA_NOMBRE'");
    $pdo->exec("UPDATE configuraciones SET valor = '2.0.0', updated_at = NOW() WHERE clave = 'SISTEMA_VERSION'");
    $pdo->exec("UPDATE ml_modelos SET fecha_entreno = NOW(), created_at = NOW()");

    // 3. Insertar 9 NUEVOS USUARIOS (Municipalidad Provincial de Yau)
    $clavePlano = 'Yau2026!';
    $hash = password_hash($clavePlano, PASSWORD_BCRYPT);

    $usuarios = [
        [1, 'Ricardo Alonso',  'Salazar Chávez',   'admin@muniyau.gob.pe',            '42819304', '987601101', 1, 8],
        [2, 'Patricia Elena',  'Huamán Quispe',    'alcaldia@muniyau.gob.pe',         '40192837', '987601102', 2, 3],
        [3, 'Fernando José',   'Cárdenas Vega',    'secretaria@muniyau.gob.pe',       '43918274', '987601103', 3, 2],
        [4, 'Milagros Sofía',  'Torres Paredes',   'mesapartes@muniyau.gob.pe',       '71482930', '987601104', 4, 1],
        [5, 'Luis Alberto',    'Navarro Ríos',     'jefe.rentas@muniyau.gob.pe',      '41728394', '987601105', 5, 4],
        [6, 'Claudia Vanessa', 'Morales León',     'jefe.urbano@muniyau.gob.pe',      '44829103', '987601106', 5, 5],
        [7, 'Héctor Daniel',   'Vargas Silva',     'jefe.servicios@muniyau.gob.pe',   '45910283', '987601107', 5, 6],
        [8, 'Gabriela Lucía',  'Flores Castillo',  'asistente.rentas@muniyau.gob.pe', '72918345', '987601108', 6, 4],
        [9, 'Kevin Mauricio',  'Delgado Cruz',     'asistente.urbano@muniyau.gob.pe', '73829104', '987601109', 6, 5],
    ];

    $stmtUser = $pdo->prepare("
        INSERT INTO usuarios (id, nombres, apellidos, email, password_hash, dni, telefono, rol_id, area_id, estado, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())
    ");
    foreach ($usuarios as $u) {
        $stmtUser->execute([$u[0], $u[1], $u[2], $u[3], $hash, $u[4], $u[5], $u[6], $u[7]]);
    }

    // Asignar jefes de área reales
    $pdo->exec("UPDATE areas SET jefe_id = NULL");
    $pdo->exec("UPDATE areas SET jefe_id = 4 WHERE id = 1"); // Mesa de Partes
    $pdo->exec("UPDATE areas SET jefe_id = 3 WHERE id = 2"); // Secretaría General
    $pdo->exec("UPDATE areas SET jefe_id = 2 WHERE id = 3"); // Alcaldía
    $pdo->exec("UPDATE areas SET jefe_id = 5 WHERE id = 4"); // Rentas
    $pdo->exec("UPDATE areas SET jefe_id = 6 WHERE id = 5"); // Desarrollo Urbano
    $pdo->exec("UPDATE areas SET jefe_id = 7 WHERE id = 6"); // Servicios Públicos
    $pdo->exec("UPDATE areas SET jefe_id = 1 WHERE id = 8"); // Administración

    // 4. Insertar 8 NUEVOS CIUDADANOS (6 Personas Naturales + 2 Personas Jurídicas)
    $personas = [
        [1, 'NATURAL',  'DNI', '70451289', 'mateo.rojas@correo.pe',           '954112201'],
        [2, 'NATURAL',  'DNI', '46128930', 'carmen.valverde@correo.pe',       '954112202'],
        [3, 'NATURAL',  'DNI', '72938411', 'angel.sanchez@correo.pe',         '954112203'],
        [4, 'NATURAL',  'DNI', '43219876', 'rosa.gutierrez@correo.pe',        '954112204'],
        [5, 'NATURAL',  'DNI', '75120934', 'renzo.campos@correo.pe',          '954112205'],
        [6, 'NATURAL',  'DNI', '48901234', 'fiorella.pacheco@correo.pe',      '954112206'],
        [7, 'JURIDICA', 'RUC', '20604518921', 'contacto@inversionesyau.pe',   '954112207'],
        [8, 'JURIDICA', 'RUC', '20608934112', 'proyectos@andinasur.pe',      '954112208'],
    ];

    $stmtPers = $pdo->prepare("
        INSERT INTO personas (id, tipo_persona, tipo_documento, num_documento, email, telefono, estado, created_at)
        VALUES (?, ?, ?, ?, ?, ?, 1, NOW())
    ");
    foreach ($personas as $p) {
        $stmtPers->execute($p);
    }

    $naturales = [
        [1, 'MATEO SEBASTIÁN', 'ROJAS',     'BENÍTEZ',  'JR. 28 DE JULIO 145',      'YAU', 'YAU', 'LIMA', '151001'],
        [2, 'CARMEN ROSA',     'VALVERDE',  'MENDOZA',  'AV. LIBERTAD 320',         'YAU', 'YAU', 'LIMA', '151001'],
        [3, 'ÁNGEL GABRIEL',   'SÁNCHEZ',   'LOZANO',   'CA. LOS PINOS 218',        'YAU', 'YAU', 'LIMA', '151001'],
        [4, 'ROSA MARÍA',      'GUTIÉRREZ', 'PEÑA',     'JR. GRAU 410',             'YAU', 'YAU', 'LIMA', '151001'],
        [5, 'RENZO ALEJANDRO', 'CAMPOS',    'AGUILAR',  'PSJE. LAS FLORES 112',     'YAU', 'YAU', 'LIMA', '151001'],
        [6, 'FIORELLA JAZMÍN', 'PACHECO',   'NÚÑEZ',    'AV. PROGRESO 508',         'YAU', 'YAU', 'LIMA', '151001'],
    ];

    $stmtNat = $pdo->prepare("
        INSERT INTO personas_naturales (fk_persona_id, nombres, ape_paterno, ape_materno, direccion, distrito, provincia, departamento, ubigeo, direccion_completa, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    foreach ($naturales as $n) {
        $dirCompleta = "{$n[4]}, {$n[5]}, {$n[6]}, {$n[7]}";
        $stmtNat->execute([$n[0], $n[1], $n[2], $n[3], $n[4], $n[5], $n[6], $n[7], $n[8], $dirCompleta]);
    }

    $juridicas = [
        [7, 'INVERSIONES COMERCIALES YAU S.A.C.', 'ACTIVO', 'HABIDO', 'AV. COMERCIO 615', 'YAU', 'YAU', 'LIMA', '151001'],
        [8, 'CONSTRUCTORA ANDINA DEL SUR E.I.R.L.', 'ACTIVO', 'HABIDO', 'JR. BOLOGNESI 290', 'YAU', 'YAU', 'LIMA', '151001'],
    ];

    $stmtJur = $pdo->prepare("
        INSERT INTO personas_juridicas (fk_persona_id, razon_social, estado_sunat, condicion, direccion, distrito, provincia, departamento, ubigeo, direccion_completa, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    foreach ($juridicas as $j) {
        $dirCompleta = "{$j[4]}, {$j[5]}, {$j[6]}, {$j[7]}";
        $stmtJur->execute([$j[0], $j[1], $j[2], $j[3], $j[4], $j[5], $j[6], $j[7], $j[8], $dirCompleta]);
    }

    // 5. Insertar 14 TRÁMITES NUEVOS distribuidos en los últimos meses (fechas relativas a HOY)
    $tramites = [
        // [id, codigo, ciudadano_id, tipo_id, area_id, reg_user, asig_user, asunto, desc, comp, p_man, p_ml, dias_est, prob_ret, alerta, estado, v_obs, v_der, dias_atras, dias_fin_atras]
        [1,  'EXP-2026-0001', 7, 2, 4, 4, 8, 'Licencia de Funcionamiento - Minimarket Central',        'Solicitud de licencia comercial para establecimiento en Av. Comercio 615.',             3, 'ALTA',  'ALTA',  12, 0.22, 0, 'FINALIZADO', 0, 2, 95, 84],
        [2,  'EXP-2026-0002', 1, 4, 1, 4, 4, 'Constancia de Domicilio para trámite bancario',          'Solicitud de constancia domiciliaria en Jr. 28 de Julio 145.',                         1, 'BAJA',  'BAJA',   4, 0.08, 0, 'FINALIZADO', 0, 1, 82, 79],
        [3,  'EXP-2026-0003', 8, 6, 5, 4, 9, 'Licencia de Construcción - Edificio Multifamiliar',      'Proyecto de edificación de 3 niveles con planos aprobados en Jr. Bolognesi 290.',       3, 'ALTA',  'ALTA',  24, 0.45, 0, 'APROBADO',   1, 3, 68, 49],
        [4,  'EXP-2026-0004', 2, 7, 4, 4, 8, 'Certificado de No Adeudo Tributario 2026',               'Certificado predial y de arbitrios al día para transferencia vehicular.',              2, 'MEDIA', 'MEDIA',  6, 0.14, 0, 'FINALIZADO', 0, 1, 55, 50],
        [5,  'EXP-2026-0005', 3, 1, 5, 4, 9, 'Certificado de Posesión - Lote 14 Sector Norte',         'Constancia de posesión continua para trámite de servicios básicos.',                   2, 'MEDIA', 'MEDIA', 14, 0.31, 0, 'FINALIZADO', 0, 2, 44, 32],
        [6,  'EXP-2026-0006', 4, 11, 2, 4, 3, 'Copia Certificada de Resolución de Alcaldía',           'Solicita copia fedateada de resolución municipal emitida en 2025.',                    1, 'BAJA',  'BAJA',   3, 0.06, 0, 'FINALIZADO', 0, 1, 36, 34],
        [7,  'EXP-2026-0007', 8, 10, 5, 4, 9, 'Conformidad de Obra - Local Comercial',                 'Inspección técnica final y conformidad de obra concluida.',                            3, 'ALTA',  'ALTA',  18, 0.84, 1, 'EN_REVISION',1, 3, 25, null],
        [8,  'EXP-2026-0008', 5, 3, 5, 4, 9, 'Certificado de Zonificación y Vías',                     'Evaluación de parámetros urbanísticos para predio urbano en Psje. Las Flores.',        2, 'MEDIA', 'ALTA',  10, 0.78, 1, 'OBSERVADO',  2, 2, 19, null],
        [9,  'EXP-2026-0009', 7, 8, 4, 4, 8, 'Permiso de Anuncio Publicitario Luminoso',               'Autorización para letrero comercial en fachada principal.',                            2, 'MEDIA', 'MEDIA', 11, 0.72, 1, 'DERIVADO',   0, 2, 16, null],
        [10, 'EXP-2026-0010', 6, 9, 6, 4, 7, 'Autorización de Feria Artesanal Plaza de Armas',         'Permiso temporal para feria de emprendedores locales de la Provincia de Yau.',         2, 'ALTA',  'ALTA',   8, 0.38, 0, 'EN_REVISION',0, 1, 10, null],
        [11, 'EXP-2026-0011', 2, 12, 5, 4, null, 'Visación de Planos para Subdivisión de Lote',        'Revisión y visación técnica de planos perimétricos y memoria descriptiva.',            3, 'ALTA',  'ALTA',  16, 0.65, 1, 'DERIVADO',   0, 2, 12, null],
        [12, 'EXP-2026-0012', 1, 5, 2, 4, 3, 'Solicitud de Acceso a la Información Pública',           'Requerimiento amparado en la Ley de Transparencia sobre presupuesto de obras.',        1, 'MEDIA', 'MEDIA',  5, 0.18, 0, 'EN_REVISION',0, 1,  4, null],
        [13, 'EXP-2026-0013', 3, 7, 4, 4, null, 'Certificado de No Adeudo - Predio Urbano',            'Verificación de estado de cuenta de impuesto predial.',                                1, 'MEDIA', 'BAJA',   5, 0.12, 0, 'PENDIENTE',  0, 0,  1, null],
        [14, 'EXP-2026-0014', 6, 2, 1, 4, null, 'Licencia de Funcionamiento - Cafetería Municipal',    'Apertura de cafetería y pastelería artesanal en Av. Progreso 508.',                    2, 'ALTA',  'ALTA',  10, 0.25, 0, 'PENDIENTE',  0, 0,  0, null],
    ];

    $stmtTram = $pdo->prepare("
        INSERT INTO tramites (
            id, codigo_expediente, fk_ciudadano_id, fk_tipo_tramite_id, fk_area_actual_id,
            fk_usuario_registro_id, fk_usuario_asignado_id, asunto, descripcion, complejidad,
            prioridad_manual, prioridad_ml, tiempo_estimado_dias, probabilidad_retraso, alerta_retraso,
            estado, veces_observado, veces_derivado, fecha_registro, fecha_asignacion,
            fecha_vencimiento, fecha_finalizacion, costo_total, created_at, updated_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, 0.00, ?, NOW()
        )
    ");

    $stmtSeg = $pdo->prepare("
        INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, descripcion, estado_anterior, estado_nuevo, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmtTA = $pdo->prepare("
        INSERT INTO tramite_areas (fk_tramite_id, fk_area_id, fk_usuario_derivo_id, fecha_ingreso, fecha_salida, activo)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $ahora = time();
    foreach ($tramites as $t) {
        $diasAtras = (int)$t[18];
        $diasFin = $t[19];
        $asigUser = $t[6];

        $tsReg = $ahora - ($diasAtras * 86400);
        $fechaReg = date('Y-m-d H:i:s', $tsReg);
        $fechaAsig = $asigUser !== null ? date('Y-m-d H:i:s', $ahora - (max(0, $diasAtras - 1) * 86400)) : null;
        $fechaVenc = date('Y-m-d H:i:s', $tsReg + ((int)$t[12] * 86400));
        $fechaFin = $diasFin !== null ? date('Y-m-d H:i:s', $ahora - ((int)$diasFin * 86400)) : null;

        $stmtTram->execute([
            $t[0], $t[1], $t[2], $t[3], $t[4], $t[5], $asigUser, $t[7], $t[8], $t[9],
            $t[10], $t[11], $t[12], $t[13], $t[14], $t[15], $t[16], $t[17],
            $fechaReg, $fechaAsig, $fechaVenc, $fechaFin, $fechaReg
        ]);

        // Seguimiento inicial (Mesa de Partes)
        $stmtSeg->execute([
            $t[0], 4, 1, 'REGISTRO',
            "Expediente {$t[1]} registrado en Mesa de Partes y priorizado por IA ({$t[11]}).",
            null, 'PENDIENTE', $fechaReg
        ]);

        // Seguimiento intermedio si ya salió de PENDIENTE
        if ($t[15] !== 'PENDIENTE') {
            $fechaPaso2 = date('Y-m-d H:i:s', $ahora - (max(0, $diasAtras - 1) * 86400));
            $stmtSeg->execute([
                $t[0], 3, $t[4], 'DERIVACION',
                'Expediente derivado al área técnica competente para evaluación.',
                'PENDIENTE', 'DERIVADO', $fechaPaso2
            ]);
        }

        if ($t[15] === 'OBSERVADO') {
            $fechaObs = date('Y-m-d H:i:s', $ahora - (max(0, $diasAtras - 5) * 86400));
            $stmtSeg->execute([
                $t[0], $asigUser ?? 6, $t[4], 'OBSERVACION',
                'Se requiere adjuntar plano firmado por ingeniero colegiado para continuar el trámite.',
                'EN_REVISION', 'OBSERVADO', $fechaObs
            ]);
        } elseif (in_array($t[15], ['FINALIZADO', 'APROBADO'], true)) {
            $stmtSeg->execute([
                $t[0], $asigUser ?? 5, $t[4], 'FINALIZACION',
                "Trámite resuelto y concluido con estado {$t[15]}. Notificación enviada al ciudadano.",
                'EN_REVISION', $t[15], $fechaFin ?? date('Y-m-d H:i:s')
            ]);
        }

        $activo = in_array($t[15], ['FINALIZADO', 'APROBADO'], true) ? 0 : 1;
        $stmtTA->execute([$t[0], $t[4], 4, $fechaReg, $fechaFin, $activo]);
    }

    // 6. Insertar NOTIFICACIONES actualizadas para SIGDOC-YAU
    $notifs = [
        [1, null, 'Bienvenido a SIGDOC-YAU v2.0', 'Plataforma de Gestión Documental y Selección de Currículos con IA activa para la Municipalidad Provincial de Yau.', 0],
        [1, 7,    'Alerta ML: Posible retraso en Desarrollo Urbano', 'El expediente EXP-2026-0007 presenta 84% de probabilidad de retraso. Se recomienda atención prioritaria.', 0],
        [1, 8,    'Cuello de botella detectado en Desarrollo Urbano', 'El área concentra 3 trámites críticos pendientes con demora superior al promedio.', 0],
        [6, 7,    'Expediente crítico asignado a su área', 'EXP-2026-0007 (Conformidad de Obra) requiere revisión urgente por alerta predictiva.', 0],
        [5, 9,    'Trámite derivado a Rentas', 'El expediente EXP-2026-0009 fue derivado a su área para evaluación.', 0],
        [4, 14,   'Prioridad ALTA asignada por IA', 'EXP-2026-0014 fue clasificado con prioridad ALTA por el modelo Random Forest.', 0],
    ];
    $stmtNotif = $pdo->prepare("
        INSERT INTO notificaciones (fk_usuario_id, fk_tramite_id, tipo, asunto, mensaje, leido, fecha_envio, estado_envio, created_at)
        VALUES (?, ?, 'SISTEMA', ?, ?, ?, NOW(), 'ENVIADO', NOW())
    ");
    foreach ($notifs as $nf) {
        $stmtNotif->execute($nf);
    }

    // 7. Insertar AUDITORÍA inicial limpia
    $auditorias = [
        [1, 'LOGIN',         'usuarios',      1,    '{"email":"admin@muniyau.gob.pe","rol":"ADMINISTRADOR"}', 'INFO'],
        [4, 'CREAR',         'tramites',      14,   '{"expediente":"EXP-2026-0014","prioridad_ml":"ALTA"}',   'INFO'],
        [6, 'ACTUALIZAR',    'tramites',      8,    '{"estado":"OBSERVADO","area":"DESARROLLO URBANO"}',     'WARNING'],
        [1, 'ACTUALIZAR',    'configuraciones', 17, '{"clave":"SISTEMA_NOMBRE","valor":"SIGDOC-YAU"}',        'INFO'],
        [1, 'REENTRENAR_ML', 'ml_modelos',    null, '{"modelos_activos":4,"entidad":"Municipalidad de Yau"}', 'INFO'],
    ];
    $stmtAud = $pdo->prepare("
        INSERT INTO auditoria (fk_usuario_id, accion, entidad, entidad_id, datos_nuevos, ip_origen, nivel, created_at)
        VALUES (?, ?, ?, ?, ?, '127.0.0.1', ?, NOW())
    ");
    foreach ($auditorias as $au) {
        $stmtAud->execute($au);
    }

    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

    echo "=============================================================\n";
    echo "  BASE DE DATOS RENOVADA EXITOSAMENTE PARA SIGDOC-YAU v2.0\n";
    echo "=============================================================\n";
    echo "  - 9 usuarios nuevos (@muniyau.gob.pe) | Clave: {$clavePlano}\n";
    echo "  - 8 ciudadanos nuevos de Yau (6 naturales + 2 empresas RUC)\n";
    echo "  - 14 tramites nuevos con prioridades ML, alertas y seguimiento\n";
    echo "  - Notificaciones y auditoria renovadas\n";
    echo "=============================================================\n";

} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
