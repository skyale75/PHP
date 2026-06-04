<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

$module = require_module_access('anagrafiche');

render_header($module['title']);
?>
<section class="panel">
    <p class="eyebrow">Modulo</p>
    <h1><?= e($module['title']) ?></h1>
    <p>Area pronta per inserire ricerca, inserimento e manutenzione delle anagrafiche.</p>
    <div class="action-row">
        <button class="button" type="button">Nuova anagrafica</button>
        <button class="button button-secondary" type="button">Cerca</button>
    </div>
</section>
<?php render_footer(); ?>
