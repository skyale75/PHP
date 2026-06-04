<?php

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: /dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login_user($username, $password)) {
        header('Location: /dashboard.php');
        exit;
    }

    $error = 'Utente o password non validi.';
}

require_once __DIR__ . '/includes/layout.php';
render_header('Accesso');
?>
<section class="login-card">
    <div>
        <p class="eyebrow">LAN interna</p>
        <h1>Accesso al portale</h1>
        <p>Inserisci le credenziali assegnate per visualizzare le funzioni disponibili per il tuo profilo.</p>
    </div>

    <?php if ($error !== null): ?>
        <div class="alert" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="login-form">
        <label>
            Utente
            <input name="username" type="text" autocomplete="username" required autofocus>
        </label>
        <label>
            Password
            <input name="password" type="password" autocomplete="current-password" required>
        </label>
        <button class="button" type="submit">Accedi</button>
    </form>

    <p class="hint">Demo iniziale: utenti <strong>admin</strong>, <strong>operatore</strong>, <strong>viewer</strong>. Password: <strong>password</strong>.</p>
</section>
<?php render_footer(); ?>
