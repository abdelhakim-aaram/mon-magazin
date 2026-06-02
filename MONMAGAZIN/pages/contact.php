<?php
// pages/contact.php

// --- [ CONSERVATION DU CODE PRÉCÉDENT DE TRAITEMENT DU FORMULAIRE ] ---
$chemin_messages = 'data/messages.txt';
$erreurs = [];
$succes = "";
$nom = $email = $sujet = $message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sujet   = isset($_POST['sujet']) ? trim($_POST['sujet']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($nom)) $erreurs['nom'] = "Le nom complet est obligatoire.";
    if (empty($email)) { $erreurs['email'] = "L'adresse email est obligatoire."; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $erreurs['email'] = "Format d'email invalide."; }
    if (empty($message)) $erreurs['message'] = "Le message est obligatoire.";

    if (empty($erreurs)) {
        $date_actuelle = date('d/m/Y H:i');
        $message_nettoye = str_replace(["\r", "\n"], " ", $message);
        $ligne_message = "{$date_actuelle} | {$nom} | {$email} | {$sujet} | {$message_nettoye}" . PHP_EOL;
        file_put_contents($chemin_messages, $ligne_message, FILE_APPEND);
        $succes = "Votre message a bien été envoyé. Merci !";
        $nom = $email = $sujet = $message = "";
    }
}
// --- [ FIN DU CODE PRÉCÉDENT ] ---


// ==========================================
// LOGIQUE DES HORAIRES DYNAMIQUES
// ==========================================

// Définition des traductions en français
$jours_fr = [
    'Monday' => 'Lundi', 'Tuesday' => 'Mardi', 'Wednesday' => 'Mercredi',
    'Thursday' => 'Jeudi', 'Friday' => 'Vendredi', 'Saturday' => 'Samedi', 'Sunday' => 'Dimanche'
];
$mois_fr = [
    'January' => 'janvier', 'February' => 'février', 'March' => 'mars', 'April' => 'avril', 'May' => 'mai', 'June' => 'juin',
    'July' => 'juillet', 'August' => 'août', 'September' => 'septembre', 'October' => 'octobre', 'November' => 'novembre', 'December' => 'décembre'
];

// Configuration des horaires par défaut
$config_horaires = [
    'Lundi'    => ['matin' => '9h - 13h', 'apres_midi' => '15h - 19h', 'statut' => 'Ouvert'],
    'Mardi'    => ['matin' => '9h - 13h', 'apres_midi' => '15h - 19h', 'statut' => 'Ouvert'],
    'Mercredi' => ['matin' => '9h - 13h', 'apres_midi' => '15h - 19h', 'statut' => 'Ouvert'],
    'Jeudi'    => ['matin' => '9h - 13h', 'apres_midi' => '15h - 19h', 'statut' => 'Ouvert'],
    'Vendredi' => ['matin' => '9h - 13h', 'apres_midi' => '15h - 19h', 'statut' => 'Ouvert'],
    'Samedi'   => ['matin' => '9h - 13h', 'apres_midi' => '—',         'statut' => 'Matin seul'],
    'Dimanche' => ['matin' => '—',        'apres_midi' => '—',         'statut' => 'Fermé']
];

// Récupération du jour actuel et de l'heure actuelle
$now = new DateTime();
$jour_nom_en = $now->format('l');
$jour_nom_fr = $jours_fr[$jour_nom_en];
$heure_minute = (int)$now->format('Hi'); // Exemple: 14h30 devient l'entier 1430

// Évaluation de l'état d'ouverture en temps réel pour aujourd'hui
$statut_actuel = "Fermé";
$info_bulle_classe = "alert-danger";

if ($jour_nom_fr !== 'Dimanche') {
    // Matin : 09:00 (0900) à 13:00 (1300)
    $ouvert_matin = ($heure_minute >= 900 && $heure_minute < 1300);
    // Après-midi : 15:00 (1500) à 19:00 (1900)
    $ouvert_apres_midi = ($jour_nom_fr !== 'Samedi' && $heure_minute >= 1500 && $heure_minute < 1900);

    if ($ouvert_matin || $ouvert_apres_midi) {
        $statut_actuel = "Ouvert";
        $info_bulle_classe = "alert-success";
    }
}
?>

<div class="alert <?= $info_bulle_classe ?> d-flex align-items-center p-3 rounded mb-4 shadow-sm">
    <div class="fs-3 me-3">🟡</div>
    <div>
        <strong class="text-dark">
            Aujourd'hui <?= $statut_actuel === 'Ouvert' ? 'ouvert' : 'fermé' ?> — 
            <?= $jour_nom_fr . ' ' . $now->format('j') . ' ' . $mois_fr[$now->format('F')] . ' ' . $now->format('Y') ?>
        </strong>
        <div class="small text-muted">
            <?php if ($statut_actuel === 'Ouvert'): ?>
                Le magasin est actuellement opérationnel. Bienvenue !
            <?php else: ?>
                Les horaires d'aujourd'hui sont terminés ou n'ont pas encore commencé. Revenez demain !
            <?php endif; ?>
            <br>
            🕒 9h00 - 13h00 | 🕒 15h00 - 19h00 (Sauf Samedi après-midi et Dimanche).
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card p-4 shadow-sm bg-white">
            <h3 class="fw-bold h4 mb-1">Contactez-nous</h3>
            <p class="text-muted small mb-4">Une question ? Un problème ? Écrivez-nous directement.</p>

            <?php if (!empty($succes)): ?>
                <div class="alert alert-success small">✓ <?= e($succes) ?></div>
            <?php endif; ?>

            <form action="" method="POST" novalidate>
                <div class="mb-2 small">
                    <label class="form-label fw-semibold mb-1">Nom complet *</label>
                    <input type="text" name="nom" class="form-control form-control-sm <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" value="<?= e($nom) ?>">
                    <?php if (isset($erreurs['nom'])): ?><div class="invalid-feedback"><?= e($erreurs['nom']) ?></div><?php endif; ?>
                </div>

                <div class="mb-2 small">
                    <label class="form-label fw-semibold mb-1">Email *</label>
                    <input type="email" name="email" class="form-control form-control-sm <?= isset($erreurs['email']) ? 'is-invalid' : '' ?>" value="<?= e($email) ?>">
                    <?php if (isset($erreurs['email'])): ?><div class="invalid-feedback"><?= e($erreurs['email']) ?></div><?php endif; ?>
                </div>

                <div class="mb-2 small">
                    <label class="form-label fw-semibold mb-1">Sujet *</label>
                    <select name="sujet" class="form-select form-select-sm">
                        <option value="Information">Information</option>
                        <option value="Reclamation">Réclamation</option>
                    </select>
                </div>

                <div class="mb-3 small">
                    <label class="form-label fw-semibold mb-1">Message *</label>
                    <textarea name="message" rows="3" class="form-control form-control-sm <?= isset($erreurs['message']) ? 'is-invalid' : '' ?>"><?= e($message) ?></textarea>
                    <?php if (isset($erreurs['message'])): ?><div class="invalid-feedback"><?= e($erreurs['message']) ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-sm px-4">Envoyer le message</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card bg-dark text-white p-3 border-0 mb-3 shadow-sm rounded">
            <h5 class="fw-bold h6 mb-2">📍 Nos coordonnées</h5>
            <ul class="list-unstyled mb-0 small lh-lg">
                <li>🏠 Cité des Métiers et des Compétences, Agadir</li>
                <li>📞 06 41 18 91 84</li>
                <li>✉️ contact@magazin.ma</li>
            </ul>
        </div>

        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold small">
                📅 Jours d'ouverture — 14 prochains jours
            </div>
            <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                <table class="table table-sm table-hover text-center align-middle mb-0 small">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Jour</th>
                            <th>Date</th>
                            <th>Matin</th>
                            <th>Après-midi</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $boucle_date = new DateTime();
                        for ($i = 0; $i < 14; $i++):
                            $nom_en = $boucle_date->format('l');
                            $nom_fr = $jours_fr[$nom_en];
                            $info_jour = $config_horaires[$nom_fr];
                            
                            // Détermination du badge couleur pour le Statut
                            if ($info_jour['statut'] === 'Ouvert') $badge = '<span class="badge bg-success small">Ouvert</span>';
                            elseif ($info_jour['statut'] === 'Matin seul') $badge = '<span class="badge bg-warning text-dark small">Matin seul</span>';
                            else $badge = '<span class="badge bg-danger small">Fermé</span>';

                            // Est-ce que c'est aujourd'hui ?
                            $est_aujourdhui = ($i === 0);
                            $ligne_classe = $est_aujourdhui ? 'table-info fw-bold' : '';
                        ?>
                            <tr class="<?= $ligne_classe ?>">
                                <td class="text-start ps-2">
                                    <?= $nom_fr ?>
                                    <?= $est_aujourdhui ? ' <span class="badge bg-dark text-white" style="font-size:10px;">Aujourd\'hui</span>' : '' ?>
                                </td>
                                <td class="text-muted"><?= $boucle_date->format('d/m/Y') ?></td>
                                <td><?= $info_jour['matin'] === '—' ? '—' : '✅ ' . $info_jour['matin'] ?></td>
                                <td><?= $info_jour['apres_midi'] === '—' ? '—' : '✅ ' . $info_jour['apres_midi'] ?></td>
                                <td><?= $badge ?></td>
                            </tr>
                        <?php 
                            $boucle_date->modify('+1 day');
                        endfor; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card text-center py-3 border-info shadow-sm bg-light">
            <div class="text-muted small fw-bold mb-1">🕒 Heure actuelle du serveur</div>
            <div class="display-6 fw-bold text-info" id="clock"><?= date('H:i:s') ?></div>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        const d = new Date();
        document.getElementById('clock').innerText = d.toTimeString().split(' ')[0];
    }, 1000);
</script>