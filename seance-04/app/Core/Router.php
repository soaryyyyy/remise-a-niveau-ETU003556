<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function traiter(Request $request): void
    {
        $methodeRefusee = false;

        foreach ($this->routes as $route) {
            $methode = $route[0];
            $motif = $route[1];
            $classe = $route[2][0];
            $fonction = $route[2][1];

            if (preg_match($motif, $request->chemin(), $parametres)) {
                if ($methode === $request->methode()) {
                    array_shift($parametres);
                    $controleur = new $classe($request);
                    $controleur->$fonction(...$parametres);
                    return;
                }
                $methodeRefusee = true;
            }
        }

        $controleur = new Controller($request);
        if ($methodeRefusee) {
            $controleur->erreur(405, 'Méthode non autorisée');
        } else {
            $controleur->erreur(404, 'Page introuvable');
        }
    }
}