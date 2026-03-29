<?php
$productJson = json_encode($produits, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$oldProduitsJson = json_encode($oldProduits, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>

<section class="page-header">
    <div>
        <h1>Interface de vente</h1>
        <p class="muted">Constituez le panier, calculez le total TTC et validez la vente.</p>
    </div>
</section>

<section class="card">
    <?php if (!empty($errors['global'])): ?>
        <div class="alert alert-danger"><?= e($errors['global']); ?></div>
    <?php endif; ?>

    <form action="<?= url('ventes/store'); ?>" method="post" id="vente-form">
        <?= App\Helpers\Csrf::input(); ?>

        <div class="grid-2">
            <div class="form-group">
                <label for="client_id">Client existant</label>
                <?php $selectedClient = (string) ($old['client_id'] ?? '1'); ?>
                <select id="client_id" name="client_id">
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= (int) $client['id']; ?>" <?= $selectedClient === (string) $client['id'] ? 'selected' : ''; ?>>
                            <?= e($client['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['client'])): ?><small class="error-text"><?= e($errors['client']); ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="client_nom">Ou créer un nouveau client</label>
                <input id="client_nom" type="text" name="client_nom" value="<?= e($old['client_nom'] ?? ''); ?>" placeholder="Nom du client">
            </div>

            <div class="form-group">
                <label for="client_email">Email client</label>
                <input id="client_email" type="email" name="client_email" value="<?= e($old['client_email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="client_telephone">Téléphone client</label>
                <input id="client_telephone" type="text" name="client_telephone" value="<?= e($old['client_telephone'] ?? ''); ?>">
            </div>

            <div class="form-group full-width">
                <label for="client_adresse">Adresse client</label>
                <input id="client_adresse" type="text" name="client_adresse" value="<?= e($old['client_adresse'] ?? ''); ?>">
            </div>
        </div>

        <hr class="separator">

        <h2>Panier</h2>
        <?php if (!empty($errors['produits'])): ?>
            <div class="alert alert-danger"><?= e($errors['produits']); ?></div>
        <?php endif; ?>

        <div class="sale-builder">
            <div class="grid-3">
                <div class="form-group">
                    <label for="produit-select">Produit</label>
                    <select id="produit-select">
                        <option value="">-- Choisir un produit --</option>
                        <?php foreach ($produits as $produit): ?>
                            <option value="<?= (int) $produit['id']; ?>">
                                <?= e($produit['nom']); ?> — <?= format_currency($produit['prix_vente']); ?> (stock: <?= (int) $produit['quantite']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantite-select">Quantité</label>
                    <input id="quantite-select" type="number" min="1" value="1">
                </div>

                <div class="form-actions align-end">
                    <button type="button" class="btn" id="add-product-btn">Ajouter au panier</button>
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table id="panier-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Stock dispo</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="panier-body">
                    <tr class="empty-row">
                        <td colspan="6" class="text-center muted">Aucun produit dans le panier.</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Total TTC</th>
                        <th id="total-general">0,00 DH</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <script type="application/json" id="products-json"><?= $productJson; ?></script>
        <script type="application/json" id="old-products-json"><?= $oldProduitsJson; ?></script>

        <div class="form-actions">
            <button class="btn" type="submit">Valider la vente</button>
            <a class="btn btn-outline" href="<?= url('ventes'); ?>">Annuler</a>
        </div>
    </form>
</section>
