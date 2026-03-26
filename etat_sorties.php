<?php
require 'connexion.php';
require 'fonctions.php';

$pageTitle = 'Etat des sorties';

$sql = "SELECT p.nom AS produit, SUM(s.quantite) AS total_sorties
        FROM sorties s
        INNER JOIN produits p ON p.id = s.produit_id
        GROUP BY s.produit_id, p.nom
        ORDER BY total_sorties DESC, p.nom ASC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();

require 'header.php';
?>

<section class="page-header">
    <div>
        <h2>Etat des sorties</h2>
        <p>Resume des quantites sorties par produit.</p>
    </div>
    <a class="btn" href="liste.php?type=sortie">Voir les sorties</a>
</section>

<section class="card">
    <?php if (empty($rows)) { ?>
        <p class="empty-state">Aucune sortie enregistree.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Total des sorties</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo e($row['produit']); ?></td>
                        <td><?php echo e($row['total_sorties']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>

<?php require 'footer.php'; ?>
