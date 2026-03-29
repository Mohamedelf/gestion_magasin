<section class="page-header">
    <div>
        <h1>Gestion des utilisateurs</h1>
        <p class="muted">CRUD complet des comptes administrateurs, vendeurs et fournisseurs.</p>
    </div>
    <a class="btn" href="<?= url('utilisateurs/create'); ?>">Nouvel utilisateur</a>
</section>

<section class="card">
    <form method="get" class="filters">
        <input type="hidden" name="route" value="utilisateurs">

        <div class="form-group">
            <label for="role">Filtrer par rôle</label>
            <select id="role" name="role">
                <option value="">Tous</option>
                <option value="admin" <?= $roleActuel === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
                <option value="vendeur" <?= $roleActuel === 'vendeur' ? 'selected' : ''; ?>>Vendeur</option>
                <option value="fournisseur" <?= $roleActuel === 'fournisseur' ? 'selected' : ''; ?>>Fournisseur</option>
            </select>
        </div>

        <div class="form-actions align-end">
            <button class="btn" type="submit">Filtrer</button>
            <a class="btn btn-outline" href="<?= url('utilisateurs'); ?>">Réinitialiser</a>
        </div>
    </form>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Date création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($utilisateurs === []): ?>
                <tr>
                    <td colspan="7" class="text-center">Aucun utilisateur trouvé.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($utilisateurs as $utilisateur): ?>
                <tr>
                    <td><?= e($utilisateur['nom']); ?></td>
                    <td><?= e($utilisateur['email']); ?></td>
                    <td><span class="badge badge-neutral"><?= e($utilisateur['role']); ?></span></td>
                    <td><?= e($utilisateur['telephone'] ?: '—'); ?></td>
                    <td><?= e($utilisateur['adresse'] ?: '—'); ?></td>
                    <td><?= e(date('d/m/Y', strtotime($utilisateur['created_at']))); ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('utilisateurs/edit', ['id' => $utilisateur['id']]); ?>">Modifier</a>
                            <form action="<?= url('utilisateurs/delete', ['id' => $utilisateur['id']]); ?>" method="post" onsubmit="return confirm('Désactiver cet utilisateur ?');">
                                <?= App\Helpers\Csrf::input(); ?>
                                <button class="btn btn-sm btn-danger">Désactiver</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
