<?php $user = current_user(); ?>

<section class="page-header">
    <div>
        <h1>Historique des ventes</h1>
        <p class="muted">
            <?= $user['role'] === 'admin' ? 'Vue complète des ventes du magasin.' : 'Consultez vos ventes enregistrées.'; ?>
        </p>
    </div>
    <a class="btn" href="<?= url('ventes/create'); ?>">Nouvelle vente</a>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Vendeur</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Détail</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($ventes === []): ?>
                <tr>
                    <td colspan="7" class="text-center">Aucune vente enregistrée.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($ventes as $vente): ?>
                <tr>
                    <td>#<?= (int) $vente['id']; ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($vente['date_vente']))); ?></td>
                    <td><?= e($vente['client_nom'] ?? 'Client comptoir'); ?></td>
                    <td><?= e($vente['vendeur_nom']); ?></td>
                    <td><?= format_currency($vente['montant_total']); ?></td>
                    <td>
                        <span class="badge <?= $vente['statut'] === 'annulee' ? 'badge-neutral' : 'badge-success'; ?>">
                            <?= e($vente['statut']); ?>
                        </span>
                    </td>
                    <td><a class="btn btn-sm btn-outline" href="<?= url('ventes/show', ['id' => $vente['id']]); ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
