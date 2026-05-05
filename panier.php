<?php
require_once("db.php");
session_start();

if (!isset($_SESSION["ID"])) { header("Location: connexion.php"); exit(); }
$uid = (int)$_SESSION["ID"];

// Suppression
if (isset($_GET["idpan"])) {
    mysqli_query($conn, "DELETE FROM panier WHERE ID_PANIER = ".(int)$_GET["idpan"]);
    header("Location: panier.php"); exit();
}

// Ajout depuis index
if (isset($_GET["idaddart"])) {
    $id_art = (int)$_GET["idaddart"];
    $existe = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ID_PANIER FROM panier WHERE ID_UTILISATEUR=$uid AND ID_ARTICLE=$id_art"));
    if ($existe) {
        mysqli_query($conn, "UPDATE panier SET QTE=QTE+1 WHERE ID_PANIER=".$existe['ID_PANIER']);
    } else {
        mysqli_query($conn, "INSERT INTO panier (QTE,ID_UTILISATEUR,ID_ARTICLE) VALUES (1,$uid,$id_art)");
    }
    header("Location: panier.php"); exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["idpan"], $_POST["action"])) {
    $idpan  = (int)$_POST["idpan"];
    $action = $_POST["action"];

    if ($action === "inc") {
        mysqli_query($conn, "UPDATE panier SET QTE=QTE+1 WHERE ID_PANIER=$idpan AND ID_UTILISATEUR=$uid");
    } elseif ($action === "dec") {
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT QTE FROM panier WHERE ID_PANIER=$idpan AND ID_UTILISATEUR=$uid"));
        if ($row && $row['QTE'] <= 1) {
            mysqli_query($conn, "DELETE FROM panier WHERE ID_PANIER=$idpan");
        } else {
            mysqli_query($conn, "UPDATE panier SET QTE=QTE-1 WHERE ID_PANIER=$idpan AND ID_UTILISATEUR=$uid");
        }
    } elseif ($action === "set" && isset($_POST["qte"])) {
        $qte = (int)$_POST["qte"];
        if ($qte <= 0) {
            mysqli_query($conn, "DELETE FROM panier WHERE ID_PANIER=$idpan AND ID_UTILISATEUR=$uid");
        } else {
            mysqli_query($conn, "UPDATE panier SET QTE=$qte WHERE ID_PANIER=$idpan AND ID_UTILISATEUR=$uid");
        }
    }

    // Réponse JSON pour le JS
    $res   = mysqli_query($conn, "SELECT p.ID_PANIER, p.QTE, a.Prix FROM panier p JOIN article a ON p.ID_ARTICLE=a.ID_ARTICLE WHERE p.ID_UTILISATEUR=$uid");
    $total = 0; $items = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $sous = $r['Prix'] * $r['QTE'];
        $total += $sous;
        $items[$r['ID_PANIER']] = ['qte' => $r['QTE'], 'sous' => number_format($sous, 2, ',', ' ')];
    }
    echo json_encode(['total' => number_format($total, 2, ',', ' '), 'items' => $items]);
    exit();
}

include 'header.php';

$res   = mysqli_query($conn, "SELECT a.ID_ARTICLE, a.Nom, a.Prix, p.ID_PANIER, p.QTE
                               FROM panier p JOIN article a ON p.ID_ARTICLE = a.ID_ARTICLE
                               WHERE p.ID_UTILISATEUR = $uid");
$total = 0;
?>

<h2 class="titre-page">Mon Panier</h2>

<?php if (mysqli_num_rows($res) == 0): ?>
<p class="panier-vide">Panier vide. <a href="index.php">Voir les produits</a></p>
<?php else: ?>
<table class="table-panier">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unit.</th>
            <th>Quantité</th>
            <th>Sous-total</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php while ($r = mysqli_fetch_assoc($res)):
            $sous = $r['Prix'] * $r['QTE'];
            $total += $sous;
        ?>
        <tr data-idpan="<?= $r['ID_PANIER'] ?>">
            <td><a href="page_produit.php?id=<?= $r['ID_ARTICLE'] ?>"><?= $r['Nom'] ?></a></td>
            <td><?= number_format($r['Prix'], 2, ',', ' ') ?> €</td>
            <td>
                <div class="qte-ctrl">
                    <button class="qte-btn" data-action="dec" data-idpan="<?= $r['ID_PANIER'] ?>">−</button>
                    <input class="qte-input" type="number" min="0" value="<?= $r['QTE'] ?>"
                        data-idpan="<?= $r['ID_PANIER'] ?>">
                    <button class="qte-btn" data-action="inc" data-idpan="<?= $r['ID_PANIER'] ?>">+</button>
                </div>
            </td>
            <td class="sous-total-cell" data-idpan="<?= $r['ID_PANIER'] ?>"><?= number_format($sous, 2, ',', ' ') ?> €
            </td>
            <td><a href="panier.php?idpan=<?= $r['ID_PANIER'] ?>" class="btn btn-secondaire">Supprimer</a></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="total-panier">Total : <strong id="total-general"><?= number_format($total, 2, ',', ' ') ?> €</strong></div>
<div style="text-align:right;margin-top:15px">
    <a href="index.php" class="btn btn-secondaire">Continuer</a>
    <a href="#" class="btn btn-principal">Valider la commande</a>
</div>
<?php endif; ?>

<style>
.qte-ctrl {
    display: inline-flex;
    align-items: center;
    border: 1px solid #e0d8ce;
    background: #fff;
}

.qte-btn {
    width: 32px;
    height: 32px;
    border: none;
    background: none;
    cursor: pointer;
    font-size: 1.1rem;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s;
}

.qte-btn:hover {
    background: #f0ebe3;
}

.qte-btn:active {
    background: #d4a96a;
}

.qte-input {
    width: 48px;
    height: 32px;
    border: none;
    border-left: 1px solid #e0d8ce;
    border-right: 1px solid #e0d8ce;
    text-align: center;
    font-family: inherit;
    font-size: .9rem;
    background: #faf8f5;
    -moz-appearance: textfield;
}

.qte-input::-webkit-inner-spin-button,
.qte-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
}

.qte-input:focus {
    outline: none;
    background: #fff;
    border-color: #d4a96a;
}

tr.ligne-supprimee {
    opacity: .3;
    pointer-events: none;
    transition: opacity .3s;
}
</style>

<script>
function majPanier(idpan, action, qte = null) {
    const body = new URLSearchParams({
        idpan,
        action
    });
    if (qte !== null) body.append('qte', qte);

    fetch('panier.php', {
            method: 'POST',
            body
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('total-general').textContent = data.total + ' €';

            for (const [id, vals] of Object.entries(data.items)) {
                const input = document.querySelector(`.qte-input[data-idpan="${id}"]`);
                const cell = document.querySelector(`.sous-total-cell[data-idpan="${id}"]`);
                if (input) input.value = vals.qte;
                if (cell) cell.textContent = vals.sous + ' €';
            }

            // Supprimer la ligne si elle n'est plus dans la réponse
            const row = document.querySelector(`tr[data-idpan="${idpan}"]`);
            if (row && !data.items[idpan]) {
                row.classList.add('ligne-supprimee');
                setTimeout(() => {
                    row.remove();
                    if (Object.keys(data.items).length === 0) location.reload();
                }, 350);
            }
        });
}

document.querySelectorAll('.qte-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        majPanier(btn.dataset.idpan, btn.dataset.action);
    });
});

document.querySelectorAll('.qte-input').forEach(input => {
    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            majPanier(input.dataset.idpan, 'set', input.value);
        }, 600);
    });
});
</script>

<?php include 'footer.php'; ?>