

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/style.css">
    <title>Document</title>
</head>

<body>
    <header>
        <nav aria-label="Navigation principale">
            <ul class="structureNavBarre">
                <li><a href="accueil" aria-label="Accueil">Accueil</a></li>
                <li><a href="propos" aria-label="Accueil">A propos</a></li>
                <li><a href="Contact" aria-label="Accueil">Contact</a></li>
                <form class="barreDeRecherche" method="get">
                    <input class="inputNavBarre" type="text" name="q" placeholder="Rechercher...">
                    <button class="buttonLoop" type="submit">🔍</button>
                </form>
            </ul>

        </nav>
    </header>

    <main>
        <?= $content ?? '' ?>
    </main>
    <footer>
        <p>&copy; 2025 MonSite MVC — Tous droits réservés.</p>
    </footer>
</body>

</html>
