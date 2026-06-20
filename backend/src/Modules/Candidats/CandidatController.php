<?php

namespace App\Modules\Candidats;

use App\core\Request;
use App\core\Response;

class CandidatController
{
    private CandidatService $service;

    public function __construct()
    {
        $this->service = new CandidatService();
    }

    /**
     * GET /auth/me
     * Retourne le profil complet de l'utilisateur connecté (Candidat ou Admin)
     * Conforme à la section 3.1 de la feuille de route
     */
    public function profile(Request $request, Response $response, array $user): void
    {
        // On récupère les informations détaillées (Table 4.2) via le service
        $profil = $this->service->getByUserId($user['id']);

        if (!$profil) {
            // Si c'est un admin sans profil candidat, on renvoie au moins les infos de base
            $response->success([
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role']
            ], "Profil utilisateur récupéré");
            return;
        }

        $response->success($profil, "Profil candidat récupéré avec succès");
    }

    /**
     * PATCH /candidats/mon-profil
     * Permet au candidat de mettre à jour ses infos de contact (Téléphone, Photo)
     * Note : Les champs nom, prenom et code_candidat restent verrouillés (Intégrité DEC)
     */
    public function update(Request $request, Response $response, array $user): void
    {
        $data = [
            'telephone' => $request->input('telephone'),
            'photo_url' => $request->input('photo_url')
        ];
        
        $updated = $this->service->updateProfile($user['id'], $data);

        if ($updated) {
            $response->success(null, "Informations de contact mises à jour");
        } else {
            $response->error("Échec de la mise à jour du profil", 500);
        }
    }
}