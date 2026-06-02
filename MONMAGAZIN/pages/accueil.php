<?php
// pages/accueil.php

// Sélection de la source d'identité prioritaire pour le bandeau d'accueil
if (isset($_SESSION['user'])) {
    $nom_affichage = $_SESSION['user']['prenom'];
    $source_type = "votre session sécurisée BDD";
} else {
    $nom_affichage = isset($_COOKIE['prenom']) ? $_COOKIE['prenom'] : '';
    $source_type = "les cookies";
}
?>

<?php if (!empty($nom_affichage)): ?>
    <div class="alert alert-success py-3 px-4 shadow-sm border-0 rounded-3 d-flex align-items-center mb-4 text-dark" role="alert" style="background-color: #d1e7dd;">
        <span class="fs-3 me-3">👋</span>
        <div>
            <strong class="d-block text-success mb-0 fs-6">Bonjour, <?= e($nom_affichage) ?> ! Bienvenue sur Mon site.</strong>
            <span class="text-muted small">Vos préférences sont mémorisées grâce à <?= $source_type ?>. <a href="index.php?page=profil" class="text-decoration-none text-primary fw-bold">Paramètres →</a></span>
        </div>
    </div>
<?php endif; ?>

<div class="py-5">
    <h1 class="display-4 fw-bold mb-2">Bienvenue dans mon magasin !</h1>
    <p class="text-success fs-5">Nous sommes ravis de vous accueillir dans notre boutique en ligne.</p>
</div>