APPLICATION DE GESTION DES ENTREES ET SORTIES

1. Copier le projet dans le dossier web de votre serveur local.
   Exemple XAMPP : C:\xampp\htdocs\tp

2. Ouvrir phpMyAdmin.

3. Importer le fichier :
   database.sql

4. Verifier les parametres de connexion dans :
   connexion.php

   Valeurs par defaut :
   - hote : 127.0.0.1
   - base : gestion_entreprise
   - utilisateur : root
   - mot de passe : vide

5. Demarrer Apache et MySQL dans XAMPP.

6. Ouvrir dans le navigateur :
   http://localhost/tp/

FICHIERS PRINCIPAUX
- index.php : tableau de bord
- ajout.php : ajout d'une entree, sortie ou commande
- liste.php : affichage des listes
- etat_sorties.php : resume des sorties par produit
- connexion.php : connexion PDO
- database.sql : base de donnees a importer

BONUS STOCK
- Une entree augmente automatiquement le stock du produit.
- Une sortie diminue automatiquement le stock du produit.
- Une sortie est refusee si le stock est insuffisant.
