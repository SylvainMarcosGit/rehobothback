<?php

// Origines autorisées : pilotables via CORS_ALLOWED_ORIGINS (liste séparée par
// des virgules) pour le déploiement. Une valeur VIDE (ou absente) retombe sur
// les origines de dev local — car env() renvoie '' quand la clé existe mais est
// vide, ce qui produirait sinon une liste vide (aucune origine autorisée).
$corsOriginsEnv = trim((string) env('CORS_ALLOWED_ORIGINS', ''));
$corsOrigins = $corsOriginsEnv !== ''
    ? $corsOriginsEnv
    : 'http://localhost:5173,http://localhost:3000,http://127.0.0.1:5173,http://127.0.0.1:3000';

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Autorise le frontend React (Vite) à consommer l'API Rehoboth.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Origines autorisées : cf. calcul de $corsOrigins ci-dessus (repli dev local
    // si CORS_ALLOWED_ORIGINS est vide ou absente).
    'allowed_origins' => array_values(array_filter(array_map('trim', explode(',', $corsOrigins)))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
