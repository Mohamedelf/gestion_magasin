<?php $user = current_user(); ?>

<section class="page-header">
    <div>
        <h1>Tableau de bord</h1>
        <p class="muted">
            Bienvenue <?= e($user['nom']); ?>.
            <?php if ($user['role'] === 'admin'): ?>
                Vue globale de l'activité du magasin.
            <?php elseif ($user['role'] === 'vendeur'): ?>
                Consultez vos ventes et accédez rapidement à la caisse.
            <?php else: ?>
                Consultez les produits que vous fournissez et leur niveau de stock.
            <?php endif; ?>
        </p>
    </div>

    <?php if (in_array($user['role'], ['admin', 'vendeur'], true)): ?>
        <a class="btn" href="<?= url('ventes/create'); ?>">Nouvelle vente</a>
    <?php endif; ?>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span class="stat-label">Produits</span>
        <strong class="stat-value"><?= (int) $stats['totalProduits']; ?></strong>
    </article>

    <article class="stat-card">
        <span class="stat-label">Stock faible</span>
        <strong class="stat-value"><?= (int) $stats['stockFaible']; ?></strong>
    </article>

    <?php if ($user['role'] !== 'fournisseur'): ?>
        <article class="stat-card">
            <span class="stat-label">Ventes</span>
            <strong class="stat-value"><?= (int) $stats['totalVentes']; ?></strong>
        </article>

        <article class="stat-card">
            <span class="stat-label">Chiffre d'affaires</span>
            <strong class="stat-value"><?= format_currency($stats['chiffreAffaires']); ?></strong>
        </article>
    <?php endif; ?>

    <?php if ($user['role'] === 'admin'): ?>
        <article class="stat-card">
            <span class="stat-label">Utilisateurs actifs</span>
            <strong class="stat-value"><?= (int) $stats['totalUtilisateurs']; ?></strong>
        </article>
    <?php endif; ?>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-header">
            <h2>Produits proches de la rupture</h2>
            <a href="<?= url('produits'); ?>">Voir le catalogue</a>
        </div>

        <?php if ($stocksFaibles === []): ?>
            <p class="muted">Aucun produit en alerte.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Qté</th>
                            <th>Seuil</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($stocksFaibles as $item): ?>
                        <tr>
                            <td><?= e($item['nom']); ?></td>
                            <td><span class="badge badge-danger"><?= (int) $item['quantite']; ?></span></td>
                            <td><?= (int) $item['seuil_alerte']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($user['role'] !== 'fournisseur'): ?>
        <section class="card">
            <div class="card-header">
                <h2>Dernières ventes</h2>
                <a href="<?= url('ventes'); ?>">Historique complet</a>
            </div>

            <?php if ($ventesRecentes === []): ?>
                <p class="muted">Aucune vente enregistrée pour le moment.</p>
            <?php else: ?>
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
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($ventesRecentes as $vente): ?>
                            <tr>
                                <td><a href="<?= url('ventes/show', ['id' => $vente['id']]); ?>">#<?= (int) $vente['id']; ?></a></td>
                                <td><?= e(date('d/m/Y H:i', strtotime($vente['date_vente']))); ?></td>
                                <td><?= e($vente['client_nom'] ?? 'Client comptoir'); ?></td>
                                <td><?= e($vente['vendeur_nom']); ?></td>
                                <td><?= format_currency($vente['montant_total']); ?></td>
                                <td>
                                    <span class="badge <?= $vente['statut'] === 'annulee' ? 'badge-neutral' : 'badge-success'; ?>">
                                        <?= e($vente['statut']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
