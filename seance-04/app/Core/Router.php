<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode, $motif, [$classe, $action]]) {
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
