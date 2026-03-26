<?php
function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function getTypeLabel($type)
{
    $labels = array(
        'entree' => 'Bon d\'entree',
        'sortie' => 'Bon de sortie',
        'commande' => 'Bon de commande',
    );

    return isset($labels[$type]) ? $labels[$type] : 'Element';
}

function getTableName($type)
{
    $tables = array(
        'entree' => 'entrees',
        'sortie' => 'sorties',
        'commande' => 'commandes',
    );

    return isset($tables[$type]) ? $tables[$type] : '';
}

function getProductCount(PDO $pdo)
{
    $stmt = $pdo->query('SELECT COUNT(*) AS total FROM produits');
    $row = $stmt->fetch();
    return (int) $row['total'];
}

function getTableCount(PDO $pdo, $table)
{
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM $table");
    $row = $stmt->fetch();
    return (int) $row['total'];
}

function getRecentRows(PDO $pdo, $table, $limit)
{
    $sql = "SELECT t.id, p.nom AS produit, t.quantite, t.date_operation
            FROM $table t
            INNER JOIN produits p ON p.id = t.produit_id
            ORDER BY t.date_operation DESC, t.id DESC
            LIMIT :limite";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limite', (int) $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
?>
