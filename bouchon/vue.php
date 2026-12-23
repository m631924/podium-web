<?php
// BOUCHON · vue.php : échapper le texte, et fabriquer une page à partir d'une vue et du gabarit.

const DOSSIER_VUES = __DIR__ . '/../app/vues';

/** Échappe une valeur avant de la mettre dans le HTML : < devient &lt;, etc. */
function e(mixed $valeur): string
{
    // À FAIRE · étape 3 : e('<script>') → '&lt;script&gt;'   e(12) → '12'
    //   Indice : htmlspecialchars(), comme dans le portfolio. Il veut du texte : (string) $valeur.
    a_faire('e() dans bouchon/vue.php : étape 3');
}

/**
 * Fabrique une page : la vue app/vues/$vue.php, posée dans app/vues/gabarit.php.
 * Chaque clé de $donnees devient une variable dans la vue : 'equipes' => [...] donne $equipes.
 */
function rendre(string $vue, array $donnees = []): string
{
    extract($donnees);

    ob_start();
    require DOSSIER_VUES . "/$vue.php";
    $contenu = ob_get_clean();

    $titre = $donnees['titre'] ?? 'Podium';

    ob_start();
    require DOSSIER_VUES . '/gabarit.php';
    return ob_get_clean();
}
