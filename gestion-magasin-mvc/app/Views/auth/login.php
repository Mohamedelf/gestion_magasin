<section class="auth-wrapper">
    <div class="card auth-card">
        <h1>Connexion</h1>
        <p class="muted">Accédez à l'application de gestion du magasin.</p>

        <?php if (!empty($errors['auth'])): ?>
            <div class="alert alert-danger"><?= e($errors['auth']); ?></div>
        <?php endif; ?>

        <form action="<?= url('login'); ?>" method="post">
            <?= App\Helpers\Csrf::input(); ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= e($old['email'] ?? ''); ?>" required>
                <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']); ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required>
                <?php if (!empty($errors['password'])): ?><small class="error-text"><?= e($errors['password']); ?></small><?php endif; ?>
            </div>

            <button class="btn btn-block" type="submit">Se connecter</button>
        </form>

        <div class="demo-box">
            <h3>Comptes de démonstration</h3>
            <ul>
                <li>Admin : <code>admin@example.com</code> / <code>admin123</code></li>
                <li>Vendeur : <code>vendeur@example.com</code> / <code>vendeur123</code></li>
                <li>Fournisseur : <code>fournisseur@example.com</code> / <code>fournisseur123</code></li>
            </ul>
        </div>
    </div>
</section>
