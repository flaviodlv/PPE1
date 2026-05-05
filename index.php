<?php
require_once("db.php");
session_start();
include 'header.php';

$search = trim($_GET['q'] ?? '');
$sql    = "SELECT a.ID_ARTICLE, a.Nom, a.Prix, m.Nom AS Marque
           FROM article a JOIN marque m ON a.ID_MARQUE = m.ID_MARQUE";

if ($search) $sql .= " WHERE a.Nom LIKE '%$search%' OR m.Nom LIKE '%$search%'";
$res = mysqli_query($conn, $sql);
?>

<div class="banniere">
    <h2>BIENVENUE DANS NOTRE BOUTIQUE</h2>
    <p>Découvrez notre sélection de produits</p>
    <a href="#produits" class="btn btn-principal">Voir les produits</a>
</div>

<h2 class="titre-page" id="produits">Nos Produits</h2>

<div class="barre-recherche">
    <form method="GET" action="#">
        <input type="text" name="q" placeholder="Rechercher un produit ou une marque..."
            value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-principal">Rechercher</button>
        <?php if ($search): ?>
        <a href="index.php" class="btn btn-secondaire">✕</a>
        <?php endif; ?>
    </form>
    <?php if ($search): ?>
    <p class="resultat-recherche">Résultats pour : <strong><?= htmlspecialchars($search) ?></strong></p>
    <?php endif; ?>
</div>

<div class="grille-produits">
    <?php while ($r = mysqli_fetch_assoc($res)): ?>
    <div class="carte-produit">
        <img src="images/<?= $r['ID_ARTICLE'] ?>.jpg" onerror="this.src='images/placeholder.jpg'">
        <div class="carte-produit-body">
            <p style="font-size:.75rem;color:#a08060;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px">
                <?= $r['Marque'] ?></p>
            <h3><?= $r['Nom'] ?></h3>
            <p class="prix"><?= number_format($r['Prix'], 2, ',', ' ') ?> €</p>
            <div class="carte-actions">
                <a href="page_produit.php?id=<?= $r['ID_ARTICLE'] ?>" class="btn btn-principal">Voir</a>
                <a href="panier.php?idaddart=<?= $r['ID_ARTICLE'] ?>"
                    class="btn-cart <?= isset($_SESSION['ID']) ? '' : 'btn-cart-guest' ?>" title="Ajouter au panier"
                    <?= isset($_SESSION['ID']) ? '' : 'onclick="return confirmGuest()"' ?>>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<style>
.carte-produit-body {
    padding: 14px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.carte-produit h3 {
    margin-bottom: 8px;
}

.carte-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-top: auto;
}

.carte-actions .btn {
    flex: 1;
    text-align: center;
}

.btn-cart {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    background: #1a1a1a;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: background .2s, transform .15s;
    text-decoration: none;
}

.btn-cart:hover {
    background: #d4a96a;
    color: #1a1a1a;
    text-decoration: none;
    transform: scale(1.08);
}

.btn-cart:active {
    transform: scale(.95);
}

.btn-cart.btn-cart-guest {
    background: #888;
}

/* Feedback ajout panier */
.btn-cart.added {
    background: #4caf50;
}
</style>

<script>
function confirmGuest() {
    return confirm("Vous devez être connecté pour ajouter au panier.\nVoulez-vous vous connecter ?") ?
        (location.href = 'connexion.php', false) : false;
}

// Feedback visuel sur le clic (intercept + animation, puis redirige)
document.querySelectorAll('.btn-cart:not(.btn-cart-guest)').forEach(btn => {
    btn.addEventListener('click', function(e) {
        this.classList.add('added');
        // On laisse le lien fonctionner normalement après l'animation
    });
});
</script>

<?php include 'footer.php'; ?>