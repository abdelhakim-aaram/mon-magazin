<?php
require_once 'includes/functions.php';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide.";
    } else {

        $db = dbConnect();

        // check email exist
        $check = $db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $erreur = "Cet email existe déjà.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'user')");
            $stmt->execute([$nom, $prenom, $email, $hash]);

            $succes = "Compte créé avec succès. Vous pouvez vous connecter.";
        }
    }
}
?>

<div class="row justify-content-center my-5">

    <div class="col-md-6">

        <div class="card shadow border-0 p-4">

            <h3 class="fw-bold mb-4 text-center">Créer un compte</h3>

            <?php if ($erreur): ?>
                <div class="alert alert-danger"><?= e($erreur) ?></div>
            <?php endif; ?>

            <?php if ($succes): ?>
                <div class="alert alert-success"><?= e($succes) ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-dark w-100 fw-bold">
                    Créer le compte
                </button>

            </form>

            <p class="text-center mt-3 small text-muted">
                Déjà un compte ? <a href="index.php?page=compte">Se connecter</a>
            </p>

        </div>
    </div>
</div>