<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

$module = require_module_access('impostazioni');

render_header($module['title']);
?>
<section class="panel">
    <p class="eyebrow">Modulo</p>
    <h1><?= e($module['title']) ?></h1>
    <p>Area riservata alla configurazione dei moduli, profili e parametri applicativi.</p>
    <div class="settings-list">
        <span>Gestione utenti</span>
        <span>Profili e autorizzazioni</span>
        <span>Parametri di sistema</span>
    </div>
</section>
<?php render_footer(); ?>
