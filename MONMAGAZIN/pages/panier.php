<?php
// pages/panier.php

// 1. Chargement du catalogue depuis le fichier texte
$catalogue = [];
if (file_exists('data/catalogue.txt')) {
    $lignes = file('data/catalogue.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lignes as $ligne) {
        list($id, $nom, $prix) = explode('|', $ligne);
        $catalogue[$id] = ['nom' => $nom, 'prix' => (float)$prix];
    }
}

// 2. Initialisation des variables pour le panier calculé
$panier_selection = [];
$total_brut = 0;
$reduction_pourcentage = 0;
$code_coupon_entre = "";

// Récupération automatique du coupon gagné en session (si existant)
if (isset($_SESSION['gagne']) && $_SESSION['gagne'] === true) {
    // Détermination de la réduction selon les tentatives stockées
    $t = $_SESSION['tentatives'] ?? 5;
    if ($t <= 1) { $reduction_pourcentage = 30; $code_coupon_entre = "BEST30"; }
    elseif ($t == 2) { $reduction_pourcentage = 25; $code_coupon_entre = "CODE25"; }
    elseif ($t == 3) { $reduction_pourcentage = 20; $code_coupon_entre = "WIN20"; }
    elseif ($t == 4) { $reduction_pourcentage = 15; $code_coupon_entre = "TRY15"; }
    else { $reduction_pourcentage = 10; $code_coupon_entre = "LAST10"; }
}

// 3. Traitement de la validation du panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_panier'])) {
    
    // a. Traitement du processeur (Radio button - Un seul choix obligatoire)
    $id_proc = $_POST['processeur'] ?? '';
    if (isset($catalogue[$id_proc])) {
        $panier_selection[] = ['categorie' => 'Processeur', 'nom' => $catalogue[$id_proc]['nom'], 'prix' => $catalogue[$id_proc]['prix']];
        $total_brut += $catalogue[$id_proc]['prix'];
    }

    // b. Traitement RAM & Stockage (Checkbox - Plusieurs choix possibles)
    $composants = $_POST['composants'] ?? [];
    foreach ($composants as $id_comp) {
        if (isset($catalogue[$id_comp])) {
            // Déterminer s'il s'agit de RAM ou Stockage pour l'affichage
            $cat = (strpos($id_comp, 'ram') !== false) ? 'RAM' : 'Stockage';
            $panier_selection[] = ['categorie' => $cat, 'nom' => $catalogue[$id_comp]['nom'], 'prix' => $catalogue[$id_comp]['prix']];
            $total_brut += $catalogue[$id_comp]['prix'];
        }
    }

    // c. Traitement des périphériques (Checkbox)
    $peripheriques = $_POST['peripheriques'] ?? [];
    foreach ($peripheriques as $id_periph) {
        if (isset($catalogue[$id_periph])) {
            $panier_selection[] = ['categorie' => 'Périphérique', 'nom' => $catalogue[$id_periph]['nom'], 'prix' => $catalogue[$id_periph]['prix']];
            $total_brut += $catalogue[$id_periph]['prix'];
        }
    }

    // d. Traitement de la garantie (Select list)
    $id_garantie = $_POST['garantie'] ?? 'g1';
    if (isset($catalogue[$id_garantie])) {
        // La garantie applique un pourcentage sur le total brut actuel ou possède un coût fixe. 
        // Suivant la capture, la formule calcule un montant basé sur le total brut.
        $taux_garantie = $catalogue[$id_garantie]['prix']; // Ex: 0.05 pour 5%
        $prix_garantie = $total_brut * $taux_garantie;
        
        $panier_selection[] = ['categorie' => 'Garantie', 'nom' => $catalogue[$id_garantie]['nom'], 'prix' => $prix_garantie];
        $total_brut += $prix_garantie;
    }

    // e. Traitement manuel ou forcé du code coupon saisi
    if (!empty($_POST['coupon_saisi'])) {
        $coupon = strtoupper(trim($_POST['coupon_saisi']));
        if ($coupon === 'BEST30') { $reduction_pourcentage = 30; $code_coupon_entre = "BEST30"; }
        elseif ($coupon === 'CODE25') { $reduction_pourcentage = 25; $code_coupon_entre = "CODE25"; }
        elseif ($coupon === 'WIN20') { $reduction_pourcentage = 20; $code_coupon_entre = "WIN20"; }
        elseif ($coupon === 'TRY15') { $reduction_pourcentage = 15; $code_coupon_entre = "TRY15"; }
        elseif ($coupon === 'LAST10') { $reduction_pourcentage = 10; $code_coupon_entre = "LAST10"; }
    }
}

// Calcul des totaux finaux
$montant_reduction = $total_brut * ($reduction_pourcentage / 100);
$total_a_payer = $total_brut - $montant_reduction;
?>

<h1 class="display-6 text-center fw-bold mb-4">🛒 Mon Panier</h1>
<p class="text-center text-muted mb-5">Configurez votre setup informatique et appliquez votre coupon de réduction. <a href="index.php?page=gagner" class="text-decoration-none">Gagnez un coupon →</a></p>

<form action="" method="POST">
    <div class="row">
        <div class="col-lg-7">
            
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Processeurs</span>
                    <span class="badge bg-info text-dark small">Un seul choix</span>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="processeur" id="proc1" value="i5" checked>
                        <label class="form-check-input-label d-flex justify-content-between w-100" for="proc1">
                            <span>Intel Core i5-13600K</span><strong class="text-primary">289.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="processeur" id="proc2" value="i7">
                        <label class="form-check-input-label d-flex justify-content-between w-100" for="proc2">
                            <span>Intel Core i7-13700K</span><strong class="text-primary">389.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="processeur" id="proc3" value="r5">
                        <label class="form-check-input-label d-flex justify-content-between w-100" for="proc3">
                            <span>AMD Ryzen 5 7600X</span><strong class="text-primary">249.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="processeur" id="proc4" value="r7">
                        <label class="form-check-input-label d-flex justify-content-between w-100" for="proc4">
                            <span>AMD Ryzen 7 7700X</span><strong class="text-primary">349.99 €</strong>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">Mémoire RAM & Stockage</div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="composants[]" value="ram16" id="c1">
                        <label class="form-check-label d-flex justify-content-between w-100" for="c1">
                            <span>RAM DDR5 16 Go</span><strong class="text-primary">69.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="composants[]" value="ram32" id="c2">
                        <label class="form-check-label d-flex justify-content-between w-100" for="c2">
                            <span>RAM DDR5 32 Go</span><strong class="text-primary">129.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="composants[]" value="ssd1t" id="c3">
                        <label class="form-check-label d-flex justify-content-between w-100" for="c3">
                            <span>SSD NVMe 1 To</span><strong class="text-primary">99.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="composants[]" value="ssd2t" id="c4">
                        <label class="form-check-label d-flex justify-content-between w-100" for="c4">
                            <span>SSD NVMe 2 To</span><strong class="text-primary">179.99 €</strong>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">Périphériques & Extension de couverture</div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="peripheriques[]" value="clavier" id="p1">
                        <label class="form-check-label d-flex justify-content-between w-100" for="p1">
                            <span>Clavier mécanique RGB</span><strong class="text-primary">79.99 €</strong>
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="peripheriques[]" value="souris" id="p2">
                        <label class="form-check-label d-flex justify-content-between w-100" for="p2">
                            <span>Souris gaming 16000 DPI</span><strong class="text-primary">49.99 €</strong>
                        </label>
                    </div>
                    <hr>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Choisir votre Garantie :</label>
                        <select name="garantie" class="form-select">
                            <option value="g1">Garantie 1 an (incluse) - 0.00 €</option>
                            <option value="g2">Garantie 2 ans (+5% du brut)</option>
                            <option value="g3">Garantie 3 ans (+10% du brut)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <label class="form-label fw-semibold">Code coupon de réduction :</label>
                    <input type="text" name="coupon_saisi" class="form-control text-uppercase" placeholder="Ex: BEST30" value="<?= e($code_coupon_entre) ?>">
                    <?php if ($reduction_pourcentage > 0): ?>
                        <div class="form-text text-success fw-bold">✓ Coupon Appliqué : -<?= $reduction_pourcentage ?>% de réduction !</div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" name="valider_panier" class="btn btn-primary btn-lg w-100 fw-bold shadow mb-4">🛒 Valider mon panier</button>
        </div>

        <div class="col-lg-5">
            <?php if (isset($_POST['valider_panier'])): ?>
                <div class="card shadow border-success sticky-top" style="top: 20px;">
                    <div class="card-header bg-success text-white fw-bold">
                        ✓ Récapitulatif de votre panier
                    </div>
                    <table class="table table-hover mb-0 align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Catégorie</th>
                                <th>Produit</th>
                                <th class="text-end">Prix</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($panier_selection as $item): ?>
                                <tr>
                                    <td class="text-muted text-uppercase font-monospace text-truncate" style="max-width: 100px;"><?= e($item['categorie']) ?></td>
                                    <td><?= e($item['nom']) ?></td>
                                    <td class="text-end fw-bold"><?= number_format($item['prix'], 2) ?> €</td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-light border-top">
                                <td colspan="2" class="fw-bold">Total brut</td>
                                <td class="text-end fw-bold"><?= number_format($total_brut, 2) ?> €</td>
                            </tr>
                            <?php if ($reduction_pourcentage > 0): ?>
                                <tr class="table-warning text-danger">
                                    <td colspan="2">Réduction (<?= $code_coupon_entre ?> -<?= $reduction_pourcentage ?>%)</td>
                                    <td class="text-end fw-bold">- <?= number_format($montant_reduction, 2) ?> €</td>
                                </tr>
                            <?php endif; ?>
                            <tr class="table-dark text-warning fs-5 border-top">
                                <td colspan="2" class="fw-bold">Total à payer</td>
                                <td class="text-end fw-bold"><?= number_format($total_a_payer, 2) ?> €</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="card-footer p-3 bg-white">
                        <button type="button" class="btn btn-success w-100 fw-bold py-2" onclick="alert('Redirection vers la passerelle de paiement...');">💳 Procéder au paiement</button>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center py-4">
                    <p class="mb-0">Cochez vos composants à gauche puis cliquez sur <strong>"Valider mon panier"</strong> pour afficher votre facture.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>