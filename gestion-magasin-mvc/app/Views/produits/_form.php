<?php
$old = $old ?? [];
$errors = $errors ?? [];
$isEdit = !empty($produit['id']);
$action = $isEdit ? url('produits/update', ['id' => $produit['id']]) : url('produits/store');
?>
<?php if (!empty($errors['global'])): ?>
    <div class="alert alert-danger"><?= e($errors['global']); ?></div>
<?php endif; ?>

<form action="<?= $action; ?>" method="post" enctype="multipart/form-data">
    <?= App\Helpers\Csrf::input(); ?>

    <div class="grid-2">
        <div class="form-group">
            <label for="nom">Nom du produit</label>
            <input id="nom" type="text" name="nom" value="<?= e($old['nom'] ?? ''); ?>" required>
            <?php if (!empty($errors['nom'])): ?><small class="error-text"><?= e($errors['nom']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <input id="categorie" type="text" name="categorie" value="<?= e($old['categorie'] ?? ''); ?>" required>
            <?php if (!empty($errors['categorie'])): ?><small class="error-text"><?= e($errors['categorie']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="prix_achat">Prix d'achat</label>
            <input id="prix_achat" type="number" step="0.01" min="0" name="prix_achat" value="<?= e((string) ($old['prix_achat'] ?? '0')); ?>" required>
            <?php if (!empty($errors['prix_achat'])): ?><small class="error-text"><?= e($errors['prix_achat']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="prix_vente">Prix de vente</label>
            <input id="prix_vente" type="number" step="0.01" min="0.01" name="prix_vente" value="<?= e((string) ($old['prix_vente'] ?? '0')); ?>" required>
            <?php if (!empty($errors['prix_vente'])): ?><small class="error-text"><?= e($errors['prix_vente']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="fournisseur_id">Fournisseur</label>
            <select id="fournisseur_id" name="fournisseur_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($fournisseurs as $fournisseur): ?>
                    <option value="<?= (int) $fournisseur['id']; ?>" <?= ((int) ($old['fournisseur_id'] ?? 0) === (int) $fournisseur['id']) ? 'selected' : ''; ?>>
                        <?= e($fournisseur['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['fournisseur_id'])): ?><small class="error-text"><?= e($errors['fournisseur_id']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="quantite">Quantité en stock</label>
            <input id="quantite" type="number" min="0" name="quantite" value="<?= e((string) ($old['quantite'] ?? '0')); ?>" required>
            <?php if (!empty($errors['quantite'])): ?><small class="error-text"><?= e($errors['quantite']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="seuil_alerte">Seuil d'alerte</label>
            <input id="seuil_alerte" type="number" min="0" name="seuil_alerte" value="<?= e((string) ($old['seuil_alerte'] ?? '5')); ?>" required>
            <?php if (!empty($errors['seuil_alerte'])): ?><small class="error-text"><?= e($errors['seuil_alerte']); ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="image">Image du produit</label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            <small class="muted">Formats autorisés : JPG, PNG, WEBP (2 Mo max).</small>
            <?php if ($isEdit && !empty($produit['image'])): ?>
                <div class="image-preview">
                    <img src="<?= UPLOAD_URL . '/' . e($produit['image']); ?>" alt="<?= e($produit['nom']); ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($old['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn"><?= $isEdit ? 'Mettre à jour' : 'Enregistrer'; ?></button>
        <a href="<?= url('produits'); ?>" class="btn btn-outline">Annuler</a>
    </div>
</form>
