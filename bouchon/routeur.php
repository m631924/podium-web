<?php
// BOUCHON · routeur.php : à partir de l'adresse demandée, trouver le contrôleur à appeler.

/**
 * Compare un motif de route et un chemin.
 *
 * correspond('/equipes', '/equipes')         → []
 * correspond('/equipes/{id}', '/equipes/3')  → ['id' => '3']
 * correspond('/equipes', '/matchs')          → null   (ne correspond pas)
 */
function correspond(string $motif, string $chemin): ?array
{
    $morceaux_motif = explode('/', trim($motif, '/'));
    $morceaux_chemin = explode('/', trim($chemin, '/'));

    if (count($morceaux_motif) !== count($morceaux_chemin)) {
        return null;
    }

    $parametres = [];
    foreach ($morceaux_motif as $index => $morceau_motif) {
        $morceau_chemin = $morceaux_chemin[$index];

        if (str_starts_with($morceau_motif, '{') && str_ends_with($morceau_motif, '}')) {
            $nom = substr($morceau_motif, 1, -1);
            $parametres[$nom] = $morceau_chemin;
        } elseif ($morceau_motif !== $morceau_chemin) {
            return null;
        }
    }

    return $parametres;
}

/** Parcourt la table des routes, renvoie [controleur, parametres] ou null. */
function trouver(array $routes, string $methode, string $chemin): ?array
{
    foreach ($routes as [$methode_route, $motif, $controleur]) {
        if ($methode_route !== $methode) {
            continue;
        }

        $parametres = correspond($motif, $chemin);
        if ($parametres !== null) {
            return [$controleur, $parametres];
        }
    }

    return null;
}
