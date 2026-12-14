<!-- <!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Livraison moto</title>
<style>
body{font-family:system-ui,sans-serif;max-width:1000px;margin:1.5rem auto;padding:0 1rem;color:#222}
nav{display:flex;flex-wrap:wrap;gap:.3rem 1rem;padding:.6rem 0;border-bottom:2px solid #222E76;margin-bottom:1rem}
nav a{color:#222E76;text-decoration:none;font-weight:600}nav a:hover{text-decoration:underline}
table{width:100%;border-collapse:collapse;margin:.5rem 0 1.5rem}
th,td{padding:.45rem .6rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}
tr.top td{background:#e8f5e9;font-weight:600}
a{color:#222E76}
label{display:block;margin:.6rem 0 .2rem;font-weight:600}
input,select{padding:.4rem;min-width:220px}
button{margin-top:1rem;padding:.5rem 1.2rem;background:#222E76;color:#fff;border:0;border-radius:4px;cursor:pointer}
.err{color:#b00;background:#fee;padding:.5rem .8rem;border-radius:4px}
.ok{color:#145214;background:#e8f5e9;padding:.5rem .8rem;border-radius:4px}
.vide{color:#777;font-style:italic}
.menu{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:1rem}
.menu a{display:block;padding:1rem;border:1px solid #ccd;border-radius:6px;text-decoration:none}
.menu a:hover{background:#f1f3ff}.menu small{display:block;color:#555;font-weight:400}
.cols{display:flex;flex-wrap:wrap;gap:1.5rem}.cols>*{flex:1;min-width:300px}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<nav>
  <a href="/">Accueil</a>
  <a href="/tournees">Tournées</a>
  <a href="/jours">Par jour</a>
  <a href="/benefices">Bénéfices</a>
  <a href="/pannes">Pannes</a>
  <a href="/disponibles">Disponibilité</a>
  <a href="/taux-pannes">Taux de pannes</a>
  <a href="/salaires">Salaires</a>
  <a href="/parametres">Paramètres</a>
  <span style="margin-left:auto"><?= h($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></span>
</nav>
<?php endif; ?>
<?= $content ?></body>
</html> -->
