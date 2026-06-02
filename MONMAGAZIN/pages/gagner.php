<?php
// pages/gagner.php

// 1. Initialisation du jeu (si première visite ou clic sur Rejouer)
if (!isset($_SESSION['nombre_secret'])) {
    $_SESSION['nombre_secret'] = rand(1, 10); // Nombre aléatoire entre 1 et 10
    $_SESSION['tentatives'] = 0;
    $_SESSION['gagne'] = false;
}

$message_jeu = "";
$alerte_classe = "alert-info";

// Gestion du bouton "Rejouer"
if (isset($_POST['rejouer'])) {
    unset($_SESSION['nombre_secret']);
    header("Location: index.php?page=gagner");
    exit();
}

// 2. Traitement de la proposition de l'utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proposition']) && !$_SESSION['gagne']) {
    $proposition = (int)$_POST['proposition'];
    
    if ($proposition < 1 || $proposition > 10) {
        $message_jeu = "Veuillez entrer un nombre valide entre 1 et 10.";
        $alerte_classe = "alert-warning";
    } else {
        $_SESSION['tentatives']++; // Incrémentation du compteur de tentatives

        if ($proposition === $_SESSION['nombre_secret']) {
            $_SESSION['gagne'] = true;
            $message_jeu = "🎉 Bravo ! Vous avez trouvé le nombre secret !";
            $alerte_classe = "alert-success";
        } elseif ($proposition < $_SESSION['nombre_secret']) {
            $message_jeu = "C'est plus grand ! Try again 📈";
            $alerte_classe = "alert-danger";
        } else {
            $message_jeu = "C'est plus petit ! Try again 📉";
            $alerte_classe = "alert-danger";
        }
    }
}

// 3. Détermination de la récompense actuelle selon le tableau des critères
$tentatives_actuelles = $_SESSION['tentatives'];

if ($tentatives_actuelles <= 1) {
    $reduction = "-30%"; $code_coupon = "BEST30"; $badge_classe = "bg-success";
} elseif ($tentatives_actuelles == 2) {
    $reduction = "-25%"; $code_coupon = "CODE25"; $badge_classe = "bg-primary";
} elseif ($tentatives_actuelles == 3) {
    $reduction = "-20%"; $code_coupon = "WIN20";  $badge_classe = "bg-info text-dark";
} elseif ($tentatives_actuelles == 4) {
    $reduction = "-15%"; $code_coupon = "TRY15";  $badge_classe = "bg-secondary";
} else {
    $reduction = "-10%"; $code_coupon = "LAST10"; $badge_classe = "bg-dark";
}
?>

<div class="row my-4">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">
                👤 Tableau des récompenses
            </div>
            <table class="table table-bordered table-striped mb-0 text-center align-middle small">
                <thead class="table-light">
                    <tr>
                        <th>Tentatives</th>
                        <th>Réduction</th>
                        <th>Code coupon</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 tentative</td><td><span class="badge bg-success">-30%</span></td><td class="text-danger fw-bold">BEST30</td></tr>
                    <tr><td>2 tentatives</td><td><span class="badge bg-primary">-25%</span></td><td class="text-danger fw-bold">CODE25</td></tr>
                    <tr><td>3 tentatives</td><td><span class="badge bg-info text-dark">-20%</span></td><td class="text-danger fw-bold">WIN20</td></tr>
                    <tr><td>4 tentatives</td><td><span class="badge bg-secondary">-15%</span></td><td class="text-danger fw-bold">TRY15</td></tr>
                    <tr><td>5+ tentatives</td><td><span class="badge bg-dark">-10%</span></td><td class="text-danger fw-bold">LAST10</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-8 text-center">
        <div class="fs-1 mb-2">🎰</div>
        <h1 class="fw-bold h2 mb-2">Gagnez un coupon de réduction !</h1>
        <p class="text-muted small mx-auto mb-4" style="max-width: 500px;">
            Devinez le nombre secret entre <strong>1 et 10</strong>. Moins vous avez de tentatives, plus la réduction est grande !
        </p>

        <div class="d-flex justify-content-between bg-light p-3 rounded mb-4 mx-auto small border" style="max-width: 550px;">
            <div>Tentatives : <strong class="text-primary"><?= $_SESSION['tentatives'] ?></strong></div>
            <div>Coupon actuel : <span class="badge <?= $badge_classe ?>"><?= $reduction ?> (<?= $code_coupon ?>)</span></div>
        </div>

        <?php if (!empty($message_jeu)): ?>
            <div class="alert <?= $alerte_classe ?> mx-auto mb-4" style="max-width: 550px;" role="alert">
                <?= e($message_jeu) ?>
                <?php if ($_SESSION['gagne']): ?>
                    <br><strong class="fs-5">Votre récompense finale : <?= $reduction ?> avec le code <?= $code_coupon ?> !</strong>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="mx-auto" style="max-width: 550px;">
            <?php if (!$_SESSION['gagne']): ?>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white fw-semibold small">Votre proposition (1 à 10) :</span>
                    <input type="number" name="proposition" class="form-control text-center" placeholder="?" min="1" max="10" required autofocus>
                    <button class="btn btn-primary px-4" type="submit">Valider</button>
                </div>
            <?php else: ?>
                <button type="submit" name="rejouer" class="btn btn-success px-5 py-2 fw-bold shadow-sm">🔄 Rejouer une partie</button>
            <?php endif; ?>
        </form>
    </div>
</div>