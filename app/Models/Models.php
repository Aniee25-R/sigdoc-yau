<?php
namespace App\Models;

use App\Core\Model;

class Usuario extends Model {
    protected static string $table = 'usuarios';
}

class Rol extends Model {
    protected static string $table = 'roles';
}

class Ciudadano extends Model {
    protected static string $table = 'personas'; // tabla base, backward compat
}

class Persona extends Model {
    protected static string $table = 'personas';
}

class PersonaNatural extends Model {
    protected static string $table = 'personas_naturales';
}

class PersonaJuridica extends Model {
    protected static string $table = 'personas_juridicas';
}

class Tramite extends Model {
    protected static string $table = 'tramites';
}

class Documento extends Model {
    protected static string $table = 'documentos';
}

class Seguimiento extends Model {
    protected static string $table = 'seguimiento';
}

class Notificacion extends Model {
    protected static string $table = 'notificaciones';
}

class MlPrediccion extends Model {
    protected static string $table = 'ml_predicciones';
}

class MlModelo extends Model {
    protected static string $table = 'ml_modelos';
}

class Auditoria extends Model {
    protected static string $table = 'auditoria';
}

class Configuracion extends Model {
    protected static string $table = 'configuraciones';
}

class Area extends Model {
    protected static string $table = 'areas';
}

class TipoTramite extends Model {
    protected static string $table = 'tipo_tramites';
}
