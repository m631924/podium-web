<?php
// LE GABARIT : le même en-tête et le même menu autour de chaque page.
// Variables reçues : $titre, $contenu (le HTML de la vue, déjà fabriqué).
$menu = ['/' => 'Accueil', '/equipes' => 'Classement', '/inscription' => 'Inscrire une équipe'];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · Podium</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <h1>Podium</h1>
        <nav aria-label="Navigation principale">
            <?php foreach ($menu as $adresse => $texte): ?>
                <a href="<?= e($adresse) ?>"><?= e($texte) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
        <?= $contenu ?>
    </main>
    <footer>Podium · Tournoi</footer>
</body>
</html>
