<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1><?= $title ?></h1>
        <nav>
            <a href="index.php">Accueil</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=logout">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=login">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <p>Application de location de vélos</p>
    </footer>

</body>

</html>