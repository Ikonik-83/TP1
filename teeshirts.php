<?php
// Définir la variable $page pour indiquer la page affichée.
$page = 'teeshirts';

// Inclure la partie de haut de la page.
include('parties-communes/entete.php');

// Intégration du fichier JSON pour obtenir un tableau PHP
$jsonData = file_get_contents('data/teeshirts.json'); // chemin vers le JSON
$teeshirts = json_decode($jsonData, true); // true = tableau associatif
?>
<main class="page-produits page-teeshirts">
    <article class="amorce">
        <h1><?= $_->titrePage ?></h1>
    </article>
    <article class="principal">
        <?php foreach ($teeshirts as $produit): ?>
            <div class="produit">
                <span class="image">
                    <img src="images/produits/teeshirts/<?= $produit['image'] ?>" alt="<?= $produit['nom'] ?>">
                </span>
                <span class="nom"><?= $produit['nom'] ?></span>
                <span class="prix"><?= number_format($produit['prix'], 2) ?> $</span>
            </div>
        <?php endforeach; ?>
    </article>
</main>
<?php include('parties-communes/pied2page.php'); ?>
