<?php $user = current_user(); ?>

<section class="page-header">
    <div>
        <h1>Catalogue produits</h1>
        <p class="muted">Recherche par nom, catégorie ou fournisseur. Les alertes de stock apparaissent automatiquement.</p>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
        <a class="btn" href="<?= url('produits/create'); ?>">Ajouter un produit</a>
    <?php endif; ?>
</section>

<section class="card">
    <form method="get" class="filters">
        <input type="hidden" name="route" value="produits">

        <div class="form-group">
            <label for="q">Recherche</label>
            <input id="q" type="text" name="q" value="<?= e($filters['q']); ?>" placeholder="Nom ou description">
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">Toutes</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= e($categorie); ?>" <?= $filters['categorie'] === $categorie ? 'selected' : ''; ?>>
                        <?= e($categorie); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($user['role'] === 'admin' || $user['role'] === 'vendeur'): ?>
            <div class="form-group">
                <label for="fournisseur_id">Fournisseur</label>
                <select id="fournisseur_id" name="fournisseur_id">
                    <option value="">Tous</option>
                    <?php foreach ($fournisseurs as $fournisseur): ?>
                        <option value="<?= (int) $fournisseur['id']; ?>" <?= (string) $filters['fournisseur_id'] === (string) $fournisseur['id'] ? 'selected' : ''; ?>>
                            <?= e($fournisseur['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="form-actions align-end">
            <button type="submit" class="btn">Filtrer</button>
            <a href="<?= url('produits'); ?>" class="btn btn-outline">Réinitialiser</a>
        </div>
    </form>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th>Prix achat</th>
                    <th>Prix vente</th>
                    <th>Stock</th>
                    <th>Seuil</th>
                    <th>État</th>
                    <?php if ($user['role'] === 'admin'): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($produits === []): ?>
                <tr>
                    <td colspan="<?= $user['role'] === 'admin' ? 10 : 9; ?>" class="text-center">Aucun produit trouvé.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($produits as $produit): ?>
                <?php
                $quantite = (int) $produit['quantite'];
                $seuil = (int) $produit['seuil_alerte'];
                $etatClass = 'badge-success';
                $etatText = 'Normal';

                if ($quantite === 0) {
                    $etatClass = 'badge-danger';
                    $etatText = 'Rupture';
                } elseif ($quantite <= $seuil) {
                    $etatClass = 'badge-warning';
                    $etatText = 'Alerte';
                }
                ?>
                <tr>
                    <td>
                        <?php if (!empty($produit['image'])): ?>
                            <img class="table-thumb" src="<?= UPLOAD_URL . '/' . e($produit['image']); ?>" alt="<?= e($produit['nom']); ?>">
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= e($produit['nom']); ?></strong><br>
                        <small class="muted"><?= e($produit['description'] ?: 'Sans description'); ?></small>
                    </td>
                    <td><?= e($produit['categorie']); ?></td>
                    <td><?= e($produit['fournisseur_nom']); ?></td>
                    <td><?= format_currency($produit['prix_achat']); ?></td>
                    <td><?= format_currency($produit['prix_vente']); ?></td>
                    <td><?= $quantite; ?></td>
                    <td><?= $seuil; ?></td>
                    <td><span class="badge <?= $etatClass; ?>"><?= $etatText; ?></span></td>

                    <?php if ($user['role'] === 'admin'): ?>
                        <td>
                            <div class="actions">
                                <a class="btn btn-sm btn-outline" href="<?= url('produits/edit', ['id' => $produit['id']]); ?>">Modifier</a>
                                <form action="<?= url('produits/delete', ['id' => $produit['id']]); ?>" method="post" onsubmit="return confirm('Supprimer ce produit ?');">
                                    <?= App\Helpers\Csrf::input(); ?>
                                    <button class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
