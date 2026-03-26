<?php
require 'connexion.php';
require 'fonctions.php';

$pageTitle = 'Tableau de bord';

$stats = array(
    'produits' => getProductCount($pdo),
    'entrees' => getTableCount($pdo, 'entrees'),
    'sorties' => getTableCount($pdo, 'sorties'),
    'commandes' => getTableCount($pdo, 'commandes'),
);

$recentEntrees = getRecentRows($pdo, 'entrees', 5);
$recentSorties = getRecentRows($pdo, 'sorties', 5);

require 'header.php';
?>

<section class="page-header">
    <div>
        <h2>Tableau de bord</h2>
        <p>Suivi simple et professionnel des mouvements de stock de l'entreprise.</p>
    </div>
    <a class="btn btn-primary" href="ajout.php?type=entree">Nouvelle operation</a>
</section>

<section class="cards">
    <article class="card stat-card">
        <span class="stat-label">Produits</span>
        <strong><?php echo e($stats['produits']); ?></strong>
    </article>
    <article class="card stat-card">
        <span class="stat-label">Entrees</span>
        <strong><?php echo e($stats['entrees']); ?></strong>
    </article>
    <article class="card stat-card">
        <span class="stat-label">Sorties</span>
        <strong><?php echo e($stats['sorties']); ?></strong>
    </article>
    <article class="card stat-card">
        <span class="stat-label">Commandes</span>
        <strong><?php echo e($stats['commandes']); ?></strong>
    </article>
</section>

<section class="grid-two">
    <article class="card">
        <div class="section-title">
            <h3>Dernieres entrees</h3>
            <a href="liste.php?type=entree">Voir tout</a>
        </div>

        <?php if (empty($recentEntrees)) { ?>
            <p class="empty-state">Aucune entree enregistree pour le moment.</p>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantite</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentEntrees as $row) { ?>
                        <tr>
                            <td><?php echo e($row['produit']); ?></td>
                            <td><?php echo e($row['quantite']); ?></td>
                            <td><?php echo e($row['date_operation']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </article>

    <article class="card">
        <div class="section-title">
            <h3>Dernieres sorties</h3>
            <a href="liste.php?type=sortie">Voir tout</a>
        </div>

        <?php if (empty($recentSorties)) { ?>
            <p class="empty-state">Aucune sortie enregistree pour le moment.</p>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantite</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentSorties as $row) { ?>
                        <tr>
                            <td><?php echo e($row['produit']); ?></td>
                            <td><?php echo e($row['quantite']); ?></td>
                            <td><?php echo e($row['date_operation']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </article>
</section>

<section class="card quick-links">
    <div class="section-title">
        <h3>Acces rapides</h3>
    </div>
    <div class="action-row">
        <a class="btn" href="ajout.php?type=entree">Bon d'entree</a>
        <a class="btn" href="ajout.php?type=sortie">Bon de sortie</a>
        <a class="btn" href="ajout.php?type=commande">Bon de commande</a>
        <a class="btn" href="etat_sorties.php">Resume des sorties</a>
    </div>
</section>

<?php require 'footer.php'; ?>
