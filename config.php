<?php

declare(strict_types=1);

const APP_NAME = 'Portale LAN';

return [
    'users' => [
        'admin' => [
            'name' => 'Amministratore',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi',
            'roles' => ['admin'],
        ],
        'operatore' => [
            'name' => 'Operatore',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi',
            'roles' => ['operatore'],
        ],
        'viewer' => [
            'name' => 'Consultazione',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi',
            'roles' => ['viewer'],
        ],
    ],
    'modules' => [
        [
            'id' => 'anagrafiche',
            'title' => 'Anagrafiche',
            'description' => 'Gestione e consultazione dei dati anagrafici.',
            'icon' => 'users',
            'url' => 'pages/anagrafiche.php',
            'roles' => ['admin', 'operatore'],
        ],
        [
            'id' => 'report',
            'title' => 'Report',
            'description' => 'Statistiche, esportazioni e riepiloghi operativi.',
            'icon' => 'chart',
            'url' => 'pages/report.php',
            'roles' => ['admin', 'viewer'],
        ],
        [
            'id' => 'impostazioni',
            'title' => 'Impostazioni',
            'description' => 'Configurazioni riservate agli amministratori.',
            'icon' => 'settings',
            'url' => 'pages/impostazioni.php',
            'roles' => ['admin'],
        ],
    ],
];
