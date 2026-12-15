<?php
$titre = $titre ?? 'Gestion Livraison Moto';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        header {
            background: #263849;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
        }

        header a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        main {
            background: white;
            padding: 20px;
            border-radius: 6px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        input, select, button {
            padding: 8px;
            margin: 5px 0;
        }
    </style>
</head>
<body>

<header>
    <h2>Gestion Livraison Moto</h2>

    <?php if (!empty($_SESSION['user'])): ?>
        <nav>
            <a href="/">Accueil</a>
            <a href="/tournees">Tournées</a>
            <a href="/jours">Jours</a>
            <a href="/benefices">Bénéfices</a>
            <a href="/pannes">Pannes</a>
            <a href="/disponibles">Disponibilité</a>
            <a href="/taux-pannes">Taux de pannes</a>
            <a href="/salaires">Salaires</a>
            <a href="/parametres">Paramètres</a>
            <a href="/logout">Déconnexion</a>
        </nav>
    <?php endif; ?>
</header>

<main>
    <?= $content ?? '' ?>
</main>

</body>
</html>
