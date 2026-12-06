<?php

declare(strict_types=1);

return [
    'base_datos' => [
        'host' => getenv('NEXO_DB_HOST') ?: '127.0.0.1',
        'puerto' => (int) (getenv('NEXO_DB_PUERTO') ?: 3306),
        'nombre' => getenv('NEXO_DB_NOMBRE') ?: 'bolsa_trabajo',
        'usuario' => getenv('NEXO_DB_USUARIO') ?: 'root',
        'contrasena' => getenv('NEXO_DB_CONTRASENA') ?: '',
        'charset' => 'utf8mb4',
    ],
    'aplicacion' => [
        'depuracion' => getenv('NEXO_DEPURACION') === '1',
        'zona_horaria' => 'America/Mexico_City',
        'por_pagina' => 10,
        'umbral_sugeridos' => 40.0,
        'minimo_habilidades_area' => 10,
    ],
    'cargas' => [
        'directorio' => dirname(__DIR__) . '/cargas',
        'url' => 'cargas',
        'imagen_maxima' => 2 * 1024 * 1024,
        'documento_maximo' => 5 * 1024 * 1024,
    ],
];
