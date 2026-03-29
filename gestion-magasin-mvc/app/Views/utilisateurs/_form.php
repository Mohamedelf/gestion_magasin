<?php
$old = $old ?? [];
$errors = $errors ?? [];
$isEdit = !empty($utilisateur['id']);
$action = $isEdit ? url('utilisateurs/update', ['id' => $utilisateur['id']]) : url('utilisateurs/store');
?>
<form action="<?= $action; ?>" method="post">
    <?= App\Helpers\Csrf::input(); ?>

    <div class="grid-2">
        <div class="form-group">
            <label for="nom">Nom complet</label>
            <input id="nom" type="text" name="nom" value="<?= e($old['nom'] ?? ''); ?>" required>
            <?php if (!empty($errors['nom'])): ?><small class="error-text"><?= e($errors['nom']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e($old['email'] ?? ''); ?>" required>
            <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="role">Rôle</label>
            <select id="role" name="role" required>
                <option value="">-- Choisir --</option>
                <?php foreach (['admin' => 'Administrateur', 'vendeur' => 'Vendeur', 'fournisseur' => 'Fournisseur'] as $value => $label): ?>
                    <option value="<?= $value; ?>" <?= ($old['role'] ?? '') === $value ? 'selected' : ''; ?>><?= $label; ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['role'])): ?><small class="error-text"><?= e($errors['role']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="mot_de_passe"><?= $isEdit ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe'; ?></label>
            <input id="mot_de_passe" type="password" name="mot_de_passe" <?= $isEdit ? '' : 'required'; ?>>
            <?php if (!empty($errors['mot_de_passe'])): ?><small class="error-text"><?= e($errors['mot_de_passe']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input id="telephone" type="text" name="telephone" value="<?= e($old['telephone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <input id="adresse" type="text" name="adresse" value="<?= e($old['adresse'] ?? ''); ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn"><?= $isEdit ? 'Mettre à jour' : 'Créer'; ?></button>
        <a href="<?= url('utilisateurs'); ?>" class="btn btn-outline">Annuler</a>
    </div>
</form>
