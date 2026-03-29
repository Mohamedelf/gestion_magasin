<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Accès refusé</title>
    <link rel="stylesheet" href="<?= asset('public/assets/css/style.css'); ?>">
</head>
<body>
    <main class="container page-state">
        <h1>403</h1>
        <p>Vous n'êtes pas autorisé à accéder à cette page.</p>
        <a class="btn" href="<?= current_user() ? url('dashboard') : url('login'); ?>">Retour</a>
    </main>
</body>
</html>
