<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

require_login();

$user = current_user();
$modules = visible_modules();

render_header('Dashboard');
?>
<section class="dashboard-heading">
    <div>
        <p class="eyebrow">Profilo: <?= e(implode(', ', $user['roles'])) ?></p>
        <h1>Benvenuto, <?= e($user['name']) ?></h1>
    </div>
    <p>Seleziona una funzione tra quelle abilitate per il tuo profilo.</p>
</section>

<section class="module-grid" aria-label="Funzioni disponibili">
    <?php foreach ($modules as $module): ?>
        <a class="module-card" href="/<?= e($module['url']) ?>">
            <span class="module-icon"><?= render_icon($module['icon']) ?></span>
            <span class="module-title"><?= e($module['title']) ?></span>
            <span class="module-description"><?= e($module['description']) ?></span>
        </a>
    <?php endforeach; ?>
</section>
<?php render_footer(); ?>
