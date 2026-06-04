<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

$module = require_module_access('report');

render_header($module['title']);
?>
<section class="panel">
    <p class="eyebrow">Modulo</p>
    <h1><?= e($module['title']) ?></h1>
    <p>Area predisposta per riepiloghi, filtri ed esportazioni dei dati.</p>
    <div class="metrics">
        <div><strong>12</strong><span>Report disponibili</span></div>
        <div><strong>3</strong><span>Esportazioni recenti</span></div>
    </div>
</section>
<?php render_footer(); ?>
