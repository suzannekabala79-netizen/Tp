<?php
require 'connexion.php';
require 'fonctions.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'entree';
$table = getTableName($type);

if ($table === '') {
    die('Type d\'operation invalide.');
}

$pageTitle = 'Ajouter - ' . getTypeLabel($type);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produitId = isset($_POST['produit_id']) ? (int) $_POST['produit_id'] : 0;
    $nouveauProduit = isset($_POST['nouveau_produit']) ? trim($_POST['nouveau_produit']) : '';
    $quantite = isset($_POST['quantite']) ? (int) $_POST['quantite'] : 0;
    $dateOperation = isset($_POST['date_operation']) ? $_POST['date_operation'] : '';

    if ($quantite <= 0 || $dateOperation === '') {
        $error = 'Veuillez renseigner une quantite valide et une date.';
    } else {
        try {
            $pdo->beginTransaction();

            if ($produitId <= 0 && $nouveauProduit !== '') {
                $checkStmt = $pdo->prepare('SELECT id FROM produits WHERE nom = :nom');
                $checkStmt->execute(array(':nom' => $nouveauProduit));
                $existingProduct = $checkStmt->fetch();

                if ($existingProduct) {
                    $produitId = (int) $existingProduct['id'];
                } else {
                    $insertProduct = $pdo->prepare('INSERT INTO produits (nom, stock) VALUES (:nom, 0)');
                    $insertProduct->execute(array(':nom' => $nouveauProduit));
                    $produitId = (int) $pdo->lastInsertId();
                }
            }

            if ($produitId <= 0) {
                throw new Exception('Veuillez selectionner un produit existant ou saisir un nouveau produit.');
            }

            if ($type === 'sortie') {
                $stockStmt = $pdo->prepare('SELECT stock FROM produits WHERE id = :id');
                $stockStmt->execute(array(':id' => $produitId));
                $product = $stockStmt->fetch();

                if (!$product) {
                    throw new Exception('Produit introuvable.');
                }

                if ((int) $product['stock'] < $quantite) {
                    throw new Exception('Stock insuffisant pour effectuer cette sortie.');
                }
            }

            $insertStmt = $pdo->prepare("INSERT INTO $table (produit_id, quantite, date_operation) VALUES (:produit_id, :quantite, :date_operation)");
            $insertStmt->execute(array(
                ':produit_id' => $produitId,
                ':quantite' => $quantite,
                ':date_operation' => $dateOperation,
            ));

            if ($type === 'entree') {
                $stockUpdate = $pdo->prepare('UPDATE produits SET stock = stock + :quantite WHERE id = :id');
                $stockUpdate->execute(array(':quantite' => $quantite, ':id' => $produitId));
            }

            if ($type === 'sortie') {
                $stockUpdate = $pdo->prepare('UPDATE produits SET stock = stock - :quantite WHERE id = :id');
                $stockUpdate->execute(array(':quantite' => $quantite, ':id' => $produitId));
            }

            $pdo->commit();
            $message = getTypeLabel($type) . ' enregistre avec succes.';
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = $e->getMessage();
        }
    }
}

$produitsStmt = $pdo->query('SELECT id, nom, stock FROM produits ORDER BY nom ASC');
$produits = $produitsStmt->fetchAll();

require 'header.php';
?>

<section class="page-header">
    <div>
        <h2><?php echo e(getTypeLabel($type)); ?></h2>
        <p>Ajoutez une operation en quelques secondes.</p>
    </div>
    <a class="btn" href="liste.php?type=<?php echo e($type); ?>">Voir la liste</a>
</section>

<section class="card form-card">
    <?php if ($message !== '') { ?>
        <div class="alert success"><?php echo e($message); ?></div>
    <?php } ?>

    <?php if ($error !== '') { ?>
        <div class="alert error"><?php echo e($error); ?></div>
    <?php } ?>

    <form method="post" action="ajout.php?type=<?php echo e($type); ?>">
        <div class="form-grid">
            <div>
                <label for="produit_id">Produit existant</label>
                <select name="produit_id" id="produit_id">
                    <option value="0">Choisir un produit</option>
                    <?php foreach ($produits as $produit) { ?>
                        <option value="<?php echo e($produit['id']); ?>">
                            <?php echo e($produit['nom']); ?> (stock : <?php echo e($produit['stock']); ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label for="nouveau_produit">Ou nouveau produit</label>
                <input type="text" name="nouveau_produit" id="nouveau_produit" placeholder="Ex. Sac de ciment">
            </div>

            <div>
                <label for="quantite">Quantite</label>
                <input type="number" min="1" name="quantite" id="quantite" required>
            </div>

            <div>
                <label for="date_operation">Date</label>
                <input type="date" name="date_operation" id="date_operation" value="<?php echo e(date('Y-m-d')); ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
    <p class="helper-text">Bonus stock : les entrees augmentent le stock et les sorties le diminuent automatiquement.</p>
</section>

<?php require 'footer.php'; ?>
