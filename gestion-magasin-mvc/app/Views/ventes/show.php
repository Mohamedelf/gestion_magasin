<?php $user = current_user(); ?>

<section class="page-header">
    <div>
        <h1>Détail de la vente #<?= (int) $vente['id']; ?></h1>
        <p class="muted">Facture interne et détail des lignes vendues.</p>
    </div>

    <div class="actions">
        <a class="btn btn-outline" href="<?= url('ventes'); ?>">Retour</a>
        <?php if ($user['role'] === 'admin' && $vente['statut'] === 'validee'): ?>
            <form action="<?= url('ventes/cancel', ['id' => $vente['id']]); ?>" method="post" onsubmit="return confirm('Annuler cette vente et restaurer le stock ?');">
                <?= App\Helpers\Csrf::input(); ?>
                <button class="btn btn-danger">Annuler la vente</button>
            </form>
        <?php endif; ?>
        <button class="btn" type="button" onclick="window.print()">Imprimer</button>
    </div>
</section>

<section class="card printable">
    <div class="invoice-header">
        <div>
            <h2><?= e(APP_NAME); ?></h2>
            <p class="muted">Facture / Bon de vente</p>
        </div>
        <div class="invoice-meta">
            <strong>Vente #<?= (int) $vente['id']; ?></strong><br>
            Date : <?= e(date('d/m/Y H:i', strtotime($vente['date_vente']))); ?><br>
            Statut :
            <span class="badge <?= $vente['statut'] === 'annulee' ? 'badge-neutral' : 'badge-success'; ?>">
                <?= e($vente['statut']); ?>
            </span>
        </div>
    </div>

    <div class="grid-2 invoice-infos">
        <div>
            <h3>Client</h3>
            <p>
                <?= e($vente['client_nom'] ?? 'Client comptoir'); ?><br>
                <?= e($vente['client_email'] ?? ''); ?><br>
                <?= e($vente['client_telephone'] ?? ''); ?><br>
                <?= e($vente['client_adresse'] ?? ''); ?>
            </p>
        </div>
        <div>
            <h3>Vendeur</h3>
            <p><?= e($vente['vendeur_nom']); ?></p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Qté</th>
                    <th>Prix unitaire</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($vente['lignes'] as $ligne): ?>
                <tr>
                    <td><?= e($ligne['produit_nom']); ?></td>
                    <td><?= (int) $ligne['quantite']; ?></td>
                    <td><?= format_currency($ligne['prix_unitaire']); ?></td>
                    <td><?= format_currency($ligne['sous_total']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">Montant total</th>
                    <th><?= format_currency($vente['montant_total']); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
