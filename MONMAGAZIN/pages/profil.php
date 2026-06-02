<?php
// pages/profil.php

$statut_sauvegarde = false;
$statut_effacement = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sauvegarder'])) {
        $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
        $theme  = isset($_POST['theme']) ? $_POST['theme'] : 'clair';
        $langue = isset($_POST['langue']) ? $_POST['langue'] : 'fr';

        $expiration_un_an = time() + (365 * 24 * 60 * 60);
        $expiration_trente_jours = time() + (30 * 24 * 60 * 60);

        setcookie('prenom', $prenom, $expiration_un_an, '/');
        setcookie('theme', $theme, $expiration_un_an, '/');
        setcookie('langue', $langue, $expiration_trente_jours, '/');

        $_COOKIE['prenom'] = $prenom;
        $_COOKIE['theme'] = $theme;
        $_COOKIE['langue'] = $langue;

        $statut_sauvegarde = true;

    } elseif (isset($_POST['effacer'])) {
        setcookie('prenom', '', time() - 3600, '/');
        setcookie('theme', '', time() - 3600, '/');
        setcookie('langue', '', time() - 3600, '/');

        unset($_COOKIE['prenom']);
        unset($_COOKIE['theme']);
        unset($_COOKIE['langue']);

        $statut_effacement = true;
    }
}

$cookie_prenom = $_COOKIE['prenom'] ?? null;
$cookie_theme  = $_COOKIE['theme'] ?? null;
$cookie_langue = $_COOKIE['langue'] ?? null;
?>

<div class="mb-3">
    <h1 class="display-6 fw-bold m-0">⚙️ Mes Préférences</h1>
    <p class="text-muted small">Vos préférences sont sauvegardées dans des <strong>cookies</strong> sur votre navigateur.</p>
</div>

<?php if ($statut_sauvegarde && !empty($cookie_prenom)): ?>
    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small shadow-sm d-flex justify-content-between align-items-center mb-2" role="alert">
        <span>✅ Prénom « <strong><?= e($cookie_prenom) ?></strong> » enregistré pour 1 an.</span>
        <button type="button" class="btn-close shadow-none position-relative p-0 m-0 border-0 align-middle" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small shadow-sm d-flex justify-content-between align-items-center mb-2" role="alert">
        <span>🎨 Thème « <strong><?= e($cookie_theme) ?></strong> » enregistré.</span>
        <button type="button" class="btn-close shadow-none position-relative p-0 m-0 border-0 align-middle" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small shadow-sm d-flex justify-content-between align-items-center mb-3" role="alert">
        <span>🌏 Langue enregistrée pour 30 jours.</span>
        <button type="button" class="btn-close shadow-none position-relative p-0 m-0 border-0 align-middle" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($statut_effacement): ?>
    <div class="alert alert-info py-2 px-3 small shadow-sm mb-3">🗑️ Vos préférences ont été réinitialisées.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <form action="" method="POST">
            <div class="card shadow-sm border border-secondary bg-transparent">
                <div class="card-header bg-dark text-white fw-bold small">📋 Renseigner mes préférences</div>
                <div class="card-body small text-reset">
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1">👤 Votre prénom</label>
                        <input type="text" name="prenom" class="form-control form-control-sm border-secondary text-dark bg-white" placeholder="Ex: mohamed" value="<?= e($cookie_prenom ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1">🎨 Thème d'affichage</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="theme" id="clair" value="clair" <?= ($cookie_theme !== 'sombre') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="clair">☀️ Thème clair <span class="text-muted d-block" style="font-size: 10px;">Fond blanc</span></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="theme" id="sombre" value="sombre" <?= ($cookie_theme === 'sombre') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sombre">🌙 Thème sombre <span class="text-muted d-block" style="font-size: 10px;">Fond noir</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-1">🌏 Langue préférée</label>
                        <select name="langue" class="form-select form-select-sm border-secondary text-dark bg-white">
                            <option value="fr" <?= ($cookie_langue === 'fr') ? 'selected' : '' ?>>FR Français</option>
                            <option value="ar" <?= ($cookie_langue === 'ar') ? 'selected' : '' ?>>AR Arabe</option>
                            <option value="en" <?= ($cookie_langue === 'en') ? 'selected' : '' ?>>EN Anglais</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 border-top border-secondary pt-3">
                        <button type="submit" name="sauvegarder" class="btn btn-primary btn-sm px-3 fw-bold">💾 Sauvegarder mes préférences</button>
                        <button type="submit" name="effacer" class="btn btn-outline-danger btn-sm" onclick="return confirm('Réinitialiser vos choix ?');">🗑️ Tout effacer</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3 shadow-sm border border-secondary bg-transparent">
            <div class="card-header bg-warning text-dark fw-bold small">🍪 Cookies actuellement stockés</div>
            <table class="table table-sm table-hover align-middle mb-0 small text-center" style="font-size: 11px;">
                <thead class="table-light text-dark">
                    <tr>
                        <th class="text-start ps-2">Cookie</th>
                        <th>Valeur</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody class="text-reset">
                    <tr>
                        <td class="text-start font-monospace text-danger ps-2">prenom</td>
                        <td class="fw-bold"><?= $cookie_prenom ? e($cookie_prenom) : '—' ?></td>
                        <td><span class="badge <?= $cookie_prenom ? 'bg-success' : 'bg-secondary' ?>"><?= $cookie_prenom ? '✔️ Actif' : 'Non défini' ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-start font-monospace text-danger ps-2">theme</td>
                        <td class="fw-bold"><?= $cookie_theme ? e($cookie_theme) : '—' ?></td>
                        <td><span class="badge <?= $cookie_theme ? 'bg-success' : 'bg-secondary' ?>"><?= $cookie_theme ? '✔️ Actif' : 'Non défini' ?></span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>