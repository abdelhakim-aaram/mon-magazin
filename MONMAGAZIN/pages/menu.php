<?php
// pages/menu.php

$chemin_csv = 'data/produits.csv';
$produits = [];

// Lecture sécurisée du fichier CSV
if (file_exists($chemin_csv)) {
    if (($handle = fopen($chemin_csv, "r")) !== FALSE) {
        while (($donnees = fgetcsv($handle, 1000, ";")) !== FALSE) {
            if (count($donnees) >= 5) {
                $produits[] = [
                    'nom'       => $donnees[0],
                    'categorie' => $donnees[1],
                    'prix'      => (float)$donnees[2],
                    'stock'     => (int)$donnees[3],
                    'icone'     => $donnees[4]
                ];
            }
        }
        fclose($handle);
    }
}
?>

<div class="my-4">
    <div class="d-flex align-items-center mb-1">
        <span class="fs-2 me-2">💻</span>
        <h1 class="display-6 fw-bold m-0">Nos Produits</h1>
    </div>

    <p class="text-muted small mb-4">
        Cliquez sur un produit pour voir ses détails, son prix et sa disponibilité.
    </p>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

        <?php foreach ($produits as $index => $produit): ?>

            <div class="col">
                <div class="card h-100 text-center shadow-sm border-light">

                    <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">

                        <!-- Icône -->
                        <div class="fs-1 mb-3 text-primary">
                            <?= e($produit['icone']) ?>
                        </div>

                        <!-- Nom -->
                        <h5 class="card-title fw-bold h6 mb-1 text-truncate w-100">
                            <?= e($produit['nom']) ?>
                        </h5>

                        <!-- Catégorie -->
                        <p class="text-muted small mb-3" style="font-size: 11px;">
                            <?= e($produit['categorie']) ?>
                        </p>

                        <!-- Prix -->
                        <p class="fw-bold text-primary mb-3">
                            <?= number_format($produit['prix'], 2, ',', ' ') ?> €
                        </p>

                        <!-- Stock -->
                        <div class="mb-3 w-100">
                            <?php if ($produit['stock'] === 0): ?>
                                <span class="badge bg-danger w-100 small">
                                    Rupture de stock
                                </span>

                            <?php elseif ($produit['stock'] <= 5): ?>
                                <span class="badge bg-warning text-dark w-100 small">
                                    Stock limité (<?= $produit['stock'] ?>)
                                </span>

                            <?php else: ?>
                                <span class="badge bg-success w-100 small">
                                    En stock (<?= $produit['stock'] ?>)
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Lien détails -->
                        <a href="index.php?page=produit&id=<?= $index ?>"
                           class="text-decoration-none text-primary small mt-auto"
                           style="font-size: 12px;">
                            Voir les détails →
                        </a>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>