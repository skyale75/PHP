<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';

render_header('Accesso negato');
?>
<section class="panel">
    <p class="eyebrow">403</p>
    <h1>Accesso negato</h1>
    <p>Il profilo corrente non dispone delle autorizzazioni necessarie per questa sezione.</p>
    <a class="button" href="/dashboard.php">Torna alla dashboard</a>
</section>
<?php render_footer(); ?>
