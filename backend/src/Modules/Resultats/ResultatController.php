<?php

namespace App\Modules\Resultats;

use App\core\Request;
use App\core\Response;

class ResultatController
{
    private ResultatService $service;

    public function __construct()
    {
        $this->service = new ResultatService();
    }

    /**
     * GET /resultats
     * Recherche résultats par code candidat (?code=XXX&annee=2025)
     * Rôle : Public
     */
    public function index(Request $request, Response $response): void
    {
        $code = $request->query('code');
        $annee = (int)$request->query('annee');

        if (!$code || !$annee) {
            $response->error("Paramètres code et année requis pour la recherche", 400);
            return;
        }

        $resultat = $this->service->search($code, $annee);

        if (!$resultat) {
            $response->error("Résultat introuvable ou non publié", 404);
            return;
        }

        $response->success($resultat, "Résultat trouvé");
    }

    /**
     * POST /resultats/import
     * Import CSV des résultats d'examen
     * Rôle : Admin
     */
    public function import(Request $request, Response $response): void
    {
        // On récupère les données issues du CSV (traitées en amont ou via flux)
        $data = $request->input('resultats'); 

        if (!is_array($data) || empty($data)) {
            $response->error("Données d'importation invalides ou manquantes", 400);
            return;
        }

        $count = $this->service->import($data);
        $response->success(['count' => $count], "Importation réussie de $count résultats");
    }

    /**
     * GET /resultats/{id}
     * Détail d'un résultat spécifique
     * Rôle : Authentifié
     */
    public function show(string $id, Response $response): void
    {
        $resultat = $this->service->getById($id);

        if (!$resultat) {
            $response->error("Détail du résultat spécifique introuvable", 404);
            return;
        }

        $response->success($resultat, "Détail du résultat récupéré");
    }
}