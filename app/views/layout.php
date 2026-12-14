<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> - Coopérative moto</title>
<style>
 body{font-family:system-ui,sans-serif;margin:0;background:#f5f6f8;color:#222}
 nav{background:#1f3a5f;padding:.6rem 1rem;display:flex;flex-wrap:wrap;gap:.3rem 1.2rem}
 nav a{color:#fff;text-decoration:none;font-size:.95rem} nav a:hover{text-decoration:underline}
 main{max-width:1000px;margin:1.5rem auto;padding:0 1rem}
 table{border-collapse:collapse;width:100%;background:#fff}
 th,td{border:1px solid #ccd;padding:.45rem .7rem;text-align:left} th{background:#e8ecf3}
 form.f label{display:block;margin:.6rem 0 .2rem} input,select{padding:.4rem;min-width:240px}
 button{padding:.5rem 1rem;margin-top:.8rem;cursor:pointer}
 .err{background:#fde8e8;border:1px solid #e99;padding:.5rem 1rem;margin-bottom:1rem}
 .ok{background:#e6f6e8;border:1px solid #8c8;padding:.5rem 1rem;margin-bottom:1rem}
 .card{background:#fff;padding:1rem 1.2rem;margin-bottom:1.5rem;border:1px solid #ccd}
</style>
</head>
<body>
<nav>
 <a href="/">Accueil</a>
 <a href="/tournees/nouvelle">+ Tournée</a>
 <a href="/liste-jour">Liste par jour</a>
 <a href="/benefice-moto">Bénéfice / moto</a>
 <a href="/benefice-jour">Bénéfice / jour</a>
 <a href="/rentables">Tournées rentables</a>
 <a href="/pannes/nouvelle">+ Panne</a>
 <a href="/disponibles">Motos disponibles</a>
 <a href="/taux-pannes">Taux de pannes</a>
 <a href="/salaires">Salaires</a>
 <a href="/parametres">Paramètres</a>
</nav>
<main>
<?= $body ?>
</main>
</body>
</html>
