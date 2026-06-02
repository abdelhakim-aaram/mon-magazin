<?php
// pages/compte.php
require_once 'includes/functions.php';

$erreur_login = null;

// Traitement de la Déconnexion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    unset($_SESSION['user']);
    header('Location: index.php?page=compte');
    exit();
}

// Traitement de la Connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $db = dbConnect();
        $stmt = $db->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            // Remplissage de la session exactement comme demandé sur ta diapositive
            $_SESSION['user'] = [
                'id' => (int)$user['id'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'role' => $user['role'],
                'connecte_le' => time()
            ];
            header('Location: index.php?page=compte');
            exit();
        } else {
            $erreur_login = "Identifiants introuvables ou incorrects.";
        }
    } else {
        $erreur_login = "Veuillez remplir tous les champs.";
    }
}

// AFFICHAGE 1 : L'UTILISATEUR EST CONNECTÉ -> DASHBOARD
if (isset($_SESSION['user'])): 
    $u = $_SESSION['user'];
?>
    <div class="alert alert-success alert-dismissible fade show small py-2 px-3 mb-4" role="alert">
        👋 Bienvenue, <?= e($u['prenom']) ?> !
        <button type="button" class="btn-close p-2" data-bs-dismiss="alert"></button>
    </div>

    <div class="row g-4">
        <div class="col-md-4 text-center">
            <div class="card p-4 shadow-sm bg-transparent border border-secondary text-reset">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; font-size: 24px; font-weight: bold;">
                    <?= substr(e($u['prenom']), 0, 1) . substr(e($u['nom']), 0, 1) ?>
                </div>
                <h4 class="h5 mb-0 fw-bold"><?= e($u['prenom']) ?> <?= e($u['nom']) ?></h4>
                <p class="text-muted small"><?= e($u['email']) ?></p>
                <span class="badge bg-danger px-3 py-1.5 mx-auto rounded-1 small mb-3"><?= strtoupper(e($u['role'])) ?></span>
                <form action="" method="POST" class="mt-2">
                    <button type="submit" name="logout" class="btn btn-outline-danger btn-sm w-100">🚪 Se déconnecter</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border border-secondary bg-transparent">
                <div class="card-header bg-dark text-white fw-bold small">📊 Données stockées dans $_SESSION['user']</div>
                <table class="table table-sm table-hover mb-0 text-center text-reset small" style="font-size:12px;">
                    <thead class="table-light text-dark">
                        <tr>
                            <th class="text-start ps-3">Clé $_SESSION['user']</th>
                            <th>Valeur</th>
                            <th>Type PHP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($u as $key => $val): ?>
                        <tr>
                            <td class="text-start text-danger font-monospace ps-3"><?= e($key) ?></td>
                            <td class="fw-bold"><?= e($val) ?></td>
                            <td class="text-muted"><em><?= gettype($val) ?></em></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="row justify-content-center py-4">
        <div class="col-md-5">
            <div class="card shadow border-0 bg-transparent text-reset">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h2 class="h5 m-0 fw-bold">🔒 Connexion</h2>
                </div>
                <div class="card-body p-4 border border-secondary border-top-0 rounded-bottom">
                    <?php if ($erreur_login): ?>
                        <div class="alert alert-danger p-2 small"><?= e($erreur_login) ?></div>
                    <?php endif; ?>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">📧 Adresse email</label>
                            <input type="email" name="email" class="form-control text-dark bg-white" placeholder="votre@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">🔑 Mot de passe</label>
                            <input type="password" name="password" class="form-control text-dark bg-white" placeholder="********" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 fw-bold">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>