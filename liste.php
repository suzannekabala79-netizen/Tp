<?php
require 'connexion.php';
require 'fonctions.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'entree';
$table = getTableName($type);

if ($table === '') {
    die('Type d\'operation invalide.');
}

$pageTitle = 'Liste - ' . getTypeLabel($type);

$sql = "SELECT t.id, p.nom AS produit, p.stock, t.quantite, t.date_operation
        FROM $table t
        INNER JOIN produits p ON p.id = t.produit_id
        ORDER BY t.date_operation DESC, t.id DESC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();

require 'header.php';
?>

<section class="page-header">
    <div>
        <h2><?php echo e(getTypeLabel($type)); ?></h2>
        <p>Consultez l'historique complet des operations.</p>
    </div>
    <a class="btn btn-primary" href="ajout.php?type=<?php echo e($type); ?>">Ajouter</a>
</section>

<section class="card">
    <?php if (empty($rows)) { ?>
        <p class="empty-state">Aucune donnee disponible.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Quantite</th>
                    <th>Date</th>
                    <th>Stock actuel</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo e($row['id']); ?></td>
                        <td><?php echo e($row['produit']); ?></td>
                        <td><?php echo e($row['quantite']); ?></td>
                        <td><?php echo e($row['date_operation']); ?></td>
                        <td><?php echo e($row['stock']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>

<?php require 'footer.php'; ?>
