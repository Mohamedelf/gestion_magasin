<?php
$authUser = $authUser ?? current_user();
$flashSuccess = $flashSuccess ?? null;
$flashError = $flashError ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= asset('public/assets/css/style.css'); ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="<?= url('dashboard'); ?>" class="brand"><?= e(APP_NAME); ?></a>

        <?php if ($authUser): ?>
            <nav class="nav">
                <a href="<?= url('dashboard'); ?>">Dashboard</a>
                <a href="<?= url('produits'); ?>">Produits</a>

                <?php if (in_array($authUser['role'], ['admin', 'vendeur'], true)): ?>
                    <a href="<?= url('ventes'); ?>">Ventes</a>
                <?php endif; ?>

                <?php if ($authUser['role'] === 'admin'): ?>
                    <a href="<?= url('utilisateurs'); ?>">Utilisateurs</a>
                <?php endif; ?>
            </nav>

            <div class="user-box">
                <div>
                    <strong><?= e($authUser['nom']); ?></strong><br>
                    <small><?= e(ucfirst($authUser['role'])); ?></small>
                </div>
                <form action="<?= url('logout'); ?>" method="post" class="inline-form">
                    <?= App\Helpers\Csrf::input(); ?>
                    <button class="btn btn-outline">Déconnexion</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success"><?= e($flashSuccess); ?></div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-danger"><?= e($flashError); ?></div>
    <?php endif; ?>
