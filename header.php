<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Gestion commerciale';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <div class="topbar-inner">
                <div class="brand">
                    <div class="brand-mark">GC</div>
                    <div>
                        <h1>Gestion Commerciale</h1>
                        <p>Entrees, sorties, commandes et stock</p>
                    </div>
                </div>

                <nav class="menu">
                    <a href="index.php">Tableau de bord</a>
                    <a href="ajout.php?type=entree">Bon d'entree</a>
                    <a href="ajout.php?type=sortie">Bon de sortie</a>
                    <a href="ajout.php?type=commande">Commande</a>
                    <a href="liste.php?type=entree">Entrees</a>
                    <a href="liste.php?type=sortie">Sorties</a>
                    <a href="liste.php?type=commande">Commandes</a>
                    <a href="etat_sorties.php">Etat des sorties</a>
                </nav>
            </div>
        </header>

        <main class="content">
