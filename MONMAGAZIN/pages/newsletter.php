<?php
// pages/newsletter.php

// Définition du chemin vers le fichier texte
$chemin_fichier = 'data/newesletter.txt';

// Initialisation des variables de message
$erreur = "";
$succes = "";

// 1. TRAITEMENT DU FORMULAIRE EN POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage de l'email
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // Validation du format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Le format de l'email est invalide.";
    } else {
        // Préparation de la ligne à insérer (Exemple : a@gmail.com - 31/05/2026 22:00)
        $date_actuelle = date('d/m/Y H:i');
        $ligne = $email . " - " . $date_actuelle . PHP_EOL;

        // Écriture dans le fichier (FILE_APPEND permet d'ajouter à la suite sans écraser)
        file_put_contents($chemin_fichier, $ligne, FILE_APPEND);
        
        $succes = "Merci ! Votre inscription a bien été prise en compte.";
    }
}

// 2. COMPTAGE DES UTILISATEURS INSCRITS
$nombre_inscrits = 0;
if (file_exists($chemin_fichier)) {
    // file() lit le fichier et retourne un tableau où chaque élément est une ligne
    $lignes = file($chemin_fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $nombre_inscrits = count($lignes);
}
?>

<div class="row my-4">
    <div class="col-md-8">
        <h1 class="display-5 mb-3">S'inscrire à la newsletter</h1>
        <p class="text-muted">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci, optio delectus quaerat porro minus beatae modi iusto natis nihil voluptas repudiandae fuga totam ratione ut facilis, odio ab exercitationem sed.
        </p>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger" role="alert">
                • <?= e($erreur) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <div class="alert alert-success" role="alert">
                ✓ <?= e($succes) ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="POST" class="mt-4">
            <div class="input-group mb-3" style="max-width: 500px;">
                <input type="text" class="form-control <?= !empty($erreur) ? 'is-invalid' : '' ?>" 
                       placeholder="Entrer votre email" 
                       name="email" 
                       value="<?= isset($_POST['email']) && empty($succes) ? e($_POST['email']) : '' ?>">
                <button class="btn btn-primary" type="submit">S'inscrire</button>
            </div>
        </form>

        <div class="text-muted small mt-3">
            📊 <strong><?= $nombre_inscrits ?></strong> <?= $nombre_inscrits > 1 ? 'personnes inscrites' : 'personne inscrite' ?>.
        </div>
    </div>

    <div class="col-md-4 text-end">
        <h5 class="fw-bold">Navigation</h5>
        <ul class="list-unstyled">
            <li><a href="index.php" class="text-decoration-none text-primary small">Accueil</a></li>
            <li><a href="index.php?page=menu" class="text-decoration-none text-primary small">Menu</a></li>
            <li><a href="index.php?page=newsletter" class="text-decoration-none text-primary small">Newsletter</a></li>
            <li><a href="index.php?page=contact" class="text-decoration-none text-primary small">Contact</a></li>
        </ul>
    </div>
</div>