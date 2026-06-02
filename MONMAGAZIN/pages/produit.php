<?php
// pages/produit.php

$chemin_csv = 'data/produits.csv';
$produit = null;

// 1. Récupération et sécurisation de l'ID passé dans l'URL (index.php?page=produit&id=X)
$id_produit = isset($_GET['id']) ? (int)$_GET['id'] : -1;

// 2. Recherche du produit correspondant dans le fichier CSV
if ($id_produit >= 0 && file_exists($chemin_csv)) {
    if (($handle = fopen($chemin_csv, "r")) !== FALSE) {
        $index_courant = 0;
        while (($donnees = fgetcsv($handle, 1000, ";")) !== FALSE) {
            if ($index_courant === $id_produit) {
                // Correspondance trouvée, on stocke les informations du produit
                $produit = [
                    'nom'         => $donnees[0],
                    'categorie'   => $donnees[1],
                    'prix'        => (float)$donnees[2],
                    'stock'       => (int)$donnees[3],
                    'icone'       => $donnees[4],
                    'reference'   => isset($donnees[5]) ? $donnees[5] : 'REF-' . $index_courant,
                    'description' => isset($donnees[6]) ? $donnees[6] : 'Aucune description disponible pour le moment.'
                ];
                break;
            }
            $index_courant++;
        }
        fclose($handle);
    }
}

// 3. Gestion d'erreur si le produit n'existe pas
if (!$produit) {
    echo '<div class="alert alert-danger my-4">⚠️ Produit introuvable ou ID incorrect. <a href="index.php?page=menu" class="alert-link">Retour au catalogue</a></div>';
    return; // Arrête l'exécution du fichier ici
}
?>

<nav aria-label="breadcrumb" class="my-3">
    <ol class="breadcrumb bg-transparent p-0 small">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Accueil</a></li>
        <li class="breadcrumb-item"><a href="index.php?page=menu" class="text-decoration-none">Produits</a></li>
        <li class="breadcrumb-item active text-muted" aria-current="page"><?= e($produit['nom']) ?></li>
    </ol>
</nav>

<div class="row my-4">
    <div class="col-md-4 text-center mb-4">
        <div class="card p-5 border-light shadow-sm d-flex flex-column justify-content-center align-items-center bg-white" style="min-height: 250px;">
            <div style="font-size: 6rem;" class="mb-3">
                <?= e($produit['icone']) ?>
            </div>
            <span class="badge bg-secondary px-3 py-1.5 fs-7 rounded-1"><?= e($produit['categorie']) ?></span>
        </div>
        <a href="index.php?page=menu" class="btn btn-outline-secondary btn-sm w-100 mt-3 py-2 fw-semibold shadow-sm">← Retour au catalogue</a>
    </div>

    <div class="col-md-8">
        <h1 class="display-6 fw-bold mb-1"><?= e($produit['nom']) ?></h1>
        <p class="text-muted small mb-4">Référence : <span class="text-danger fw-bold"><?= e($produit['reference']) ?></span></p>

        <p class="text-secondary mb-4 lh-base" style="font-size: 15px;">
            <?= e($produit['description']) ?>
        </p>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="card text-center p-3 border-primary shadow-sm h-100 d-flex flex-column justify-content-center bg-white">
                    <span class="text-muted small mb-1">💰 Prix unitaire</span>
                    <div class="display-6 fw-bold text-primary"><?= number_format($produit['prix'], 2, ',', ' ') ?> €</div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card text-center p-3 border-light shadow-sm h-100 d-flex flex-column justify-content-center bg-white">
                    <span class="text-muted small mb-1">📦 Disponibilité</span>
                    <div class="fs-4 fw-bold text-success mb-1"><?= $produit['stock'] ?> unités</div>
                    <div>
                        <?php if ($produit['stock'] === 0): ?>
                            <span class="badge bg-danger px-3 py-1.5 small">Rupture de stock</span>
                        <?php elseif ($produit['stock'] <= 5): ?>
                            <span class="badge bg-warning text-dark px-3 py-1.5 small">Stock limité</span>
                        <?php else: ?>
                            <span class="badge bg-success px-3 py-1.5 small">En stock</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-4 border-light shadow-sm bg-white mb-4">
            <h5 class="fw-bold h6 mb-3"><i class="bi bi-cart"></i> Commander ce produit</h5>
            
            <form action="index.php?page=panier" method="POST">
                <div class="row align-items-end g-3">
                    <div class="col-sm-4">
                        <label class="form-label fw-semibold text-muted small mb-1">Quantité</label>
                        <input type="number" id="quantite_selection" name="quantite" class="form-control" 
                               value="<?= $produit['stock'] > 0 ? 1 : 0 ?>" 
                               min="<?= $produit['stock'] > 0 ? 1 : 0 ?>" 
                               max="<?= $produit['stock'] ?>" 
                               <?= $produit['stock'] === 0 ? 'disabled' : '' ?>
                               oninput="calculerTotalEstimé(this.value, <?= $produit['prix'] ?>)">
                        <div class="form-text small" style="font-size: 10px;">Max : <?= $produit['stock'] ?></div>
                    </div>

                    <div class="col-sm-4">
                        <label class="form-label fw-semibold text-muted small mb-1">Total estimé</label>
                        <div class="form-control bg-light text-primary fw-bold" id="total_affiche">
                            <?= number_format($produit['stock'] > 0 ? $produit['prix'] : 0, 2, ',', ' ') ?> €
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm" <?= $produit['stock'] === 0 ? 'disabled' : '' ?>>
                            📥 Ajouter au panier
                        </button>
                    </div>
                </div>
                <input type="hidden" name="id_produit_ajoute" value="<?= $id_produit ?>">
            </form>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
            <a href="index.php?page=menu" class="btn btn-light border btn-sm text-secondary px-3">🔙 Retour au catalogue</a>
            <a href="index.php?page=panier" class="btn btn-light border btn-sm text-secondary px-3">🛒 Voir le panier</a>
            <a href="index.php?page=gagner" class="btn btn-light border btn-sm text-secondary px-3">🎰 Gagner un coupon</a>
        </div>

    </div>
</div>

<script>
function calculerTotalEstimé(quantite, prixUnitaire) {
    const qty = parseInt(quantite) || 0;
    const total = qty * prixUnitaire;
    // Formatage français pour l'affichage (ex: 2 599,98 €)
    document.getElementById('total_affiche').innerText = total.toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + " €";
}
</script>