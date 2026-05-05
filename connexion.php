<?php
require_once("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $res = mysqli_query($conn, "SELECT * FROM utilisateurs WHERE Login = '".$_POST["login"]."'");
    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($_POST["pwd"], $row["MDP"])) {
            $_SESSION["ID"] = $row["ID_UTILISATEUR"];
            header("Location: index.php"); exit();
        }
    }
    $erreur = "Identifiants incorrects.";
}

include 'header.php';
?>

<div class="bloc-formulaire">
    <h2>Connexion</h2>
    <?php if (isset($erreur)): ?><div class="alerte alerte-erreur"><?= $erreur ?></div><?php endif; ?>
    <form method="POST">
        <div class="champ-form"><label>Login</label><input type="text" name="login" required></div>
        <div class="champ-form"><label>Mot de passe</label><input type="password" name="pwd" required></div>
        <button type="submit" class="btn btn-principal" style="width:100%">Se connecter</button>
    </form>
    <p class="lien-form">Pas de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php include 'footer.php'; ?>
