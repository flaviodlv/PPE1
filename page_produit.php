<?php
require_once("db.php");
session_start();
include 'header.php';

$id  = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT a.*, m.Nom AS Marque FROM article a
                             JOIN marque m ON a.ID_MARQUE = m.ID_MARQUE
                             WHERE a.ID_ARTICLE = $id");
$r   = mysqli_fetch_assoc($res);
?>

<a href="index.php">&larr; Retour</a>

<div class="fiche-produit">
    <div class="image-produit">
        <img src="images/<?= $r['ID_ARTICLE'] ?>.jpg" style="max-width:100%;max-height:100%"
             onerror="this.style.display='none'">
    </div>
    <div class="infos-produit">
        <p style="color:#999;font-size:.85rem"><?= $r['Marque'] ?></p>
        <h2 class="nom-produit"><?= $r['Nom'] ?></h2>
        <p class="prix-produit"><?= number_format($r['Prix'], 2, ',', ' ') ?> €</p>
        <p class="description-produit"><?= nl2br($r['Description']) ?></p>
        <p style="color:#777;font-size:.85rem">Ref : <?= $r['Reference'] ?> | Modèle : <?= $r['Modele'] ?></p>
        <a href="panier.php?idaddart=<?= $id ?>" class="btn btn-principal">Ajouter au panier</a>
        <a href="panier.php" class="btn btn-secondaire">Voir le panier</a>
    </div>
</div>

<?php include 'footer.php'; ?>
