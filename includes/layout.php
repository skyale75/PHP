<?php

declare(strict_types=1);

function render_icon(string $name): string
{
    $icons = [
        'users' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11a4 4 0 1 0-3.2-6.4 5 5 0 0 1 0 12.8A4 4 0 0 0 16 11Z"/><path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M2 20a6 6 0 0 1 12 0"/><path d="M14 18.5a5 5 0 0 1 8 1.5"/></svg>',
        'chart' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5"/><path d="M12 16V8"/><path d="M16 16v-3"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/><path d="m19.4 15 .3 2.5-2.2 1.3-2-1a7.8 7.8 0 0 1-1.7 1l-.3 2.2h-3l-.3-2.2a7.8 7.8 0 0 1-1.7-1l-2 1-2.2-1.3.3-2.5a8 8 0 0 1-.8-1.8L2 11.8v-2.6l2.1-1.4A8 8 0 0 1 5 6L4.6 3.5l2.2-1.3 2 1a7.8 7.8 0 0 1 1.7-1l.3-2.2h3l.3 2.2a7.8 7.8 0 0 1 1.7 1l2-1 2.2 1.3L19 6a8 8 0 0 1 .8 1.8L22 9.2v2.6l-2.1 1.4a8 8 0 0 1-.5 1.8Z"/></svg>',
    ];

    return $icons[$name] ?? $icons['settings'];
}

function render_header(string $title): void
{
    $user = current_user();
    ?>
    <!doctype html>
    <html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
        <link rel="stylesheet" href="/assets/styles.css">
    </head>
    <body>
        <header class="topbar">
            <a class="brand" href="/dashboard.php"><?= e(APP_NAME) ?></a>
            <?php if ($user !== null): ?>
                <nav class="user-nav" aria-label="Menu utente">
                    <span><?= e($user['name']) ?></span>
                    <a class="button button-secondary" href="/logout.php">Esci</a>
                </nav>
            <?php endif; ?>
        </header>
        <main class="page-shell">
    <?php
}

function render_footer(): void
{
    ?>
        </main>
    </body>
    </html>
    <?php
}
