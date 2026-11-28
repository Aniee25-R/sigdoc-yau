<?php
/**
 * Configuración de APIs externas
 * NO versionar este archivo si contiene tokens reales de producción.
 */
return [

    /* ── miapi.cloud — Consulta DNI/RUC ── */
    'dni_api' => [
        'base_url' => 'https://miapi.cloud/v1',
        'token'    => getenv('DNI_API_TOKEN') ?: 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjo0MTUsImV4cCI6MTc2NTc0NjcwM30.HX2wdiyrwQ55YfmBIlnsxqY3mhEW8_gqpl1V598c1NM',
        'timeout'  => 8,
    ],

    /* ── API ML interna ── */
    'ml' => [
        'base_url' => getenv('ML_API_URL') ?: 'http://localhost:5000/api/v1',
        'key'      => getenv('ML_API_KEY')  ?: 'sigedpat-ml-key-2026',
        'timeout'  => 5,
    ],
];
