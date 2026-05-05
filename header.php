<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Novacore</title>
    <link rel="stylesheet" href="css\style.css">

</head>

<body>
    <header>
        <div class="conteneur">
            <h1><a href="index.php">Nova<span>core</span></a></h1>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="panier.php">Panier</a></li>
                    <?php if (isset($_SESSION["ID"])): ?>
                    <li><a href="deconnexion.php">Déconnexion</a></li>
                    <?php else: ?>
                    <li><a href="connexion.php">Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="conteneur">