<?php
require_once("db.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pwd = password_hash($_POST["pwd"], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO utilisateurs (Login,MDP,Prenom,Nom)
                         VALUES ('".$_POST["login"]."','$pwd','".$_POST["prenom"]."','".$_POST["nom"]."')");
    header("Location: connexion.php"); exit();
}

include 'header.php';
?>

<div class="bloc-formulaire">
    <h2>Inscription</h2>
    <form method="POST">
        <div class="champ-form"><label>Login</label><input type="text" name="login" required></div>
        <div class="champ-form"><label>Mot de passe</label><input type="password" name="pwd" required></div>
        <div class="champ-form"><label>Prénom</label><input type="text" name="prenom" required></div>
        <div class="champ-form"><label>Nom</label><input type="text" name="nom" required></div>
        <button type="submit" class="btn btn-principal" style="width:100%">Créer mon compte</button>
    </form>
    <p class="lien-form">Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php include 'footer.php'; ?>
