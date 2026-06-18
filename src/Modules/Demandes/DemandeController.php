<?php

namespace App\Modules\Demandes;

use App\core\Request;
use App\core\Response;
use App\core\DB;

class DemandeController
{
    private DemandeService $service;

    public function __construct()
    {
        $this->service = new DemandeService();
    }

    /**
     * POST /demandes
     * Soumettre une nouvelle demande (Candidat)
     */
    public function store(Request $request, Response $response, array $user): void
    {
        $typeDoc = $request->input('type_document');
        $examenId = $request->input('examen_id');

        if (!$typeDoc || !$examenId) {
            $response->error("Informations manquantes (type_document ou examen_id)", 400);
            return;
        }

        // Récupération de l'ID candidat lié à l'utilisateur connecté
        $db = DB::connection();
        $stmt = $db->prepare("SELECT id FROM candidats WHERE utilisateur_id = ?");
        $stmt->execute([$user['id']]);
        $candidat = $stmt->fetch();

        if (!$candidat) {
            $response->error("Profil candidat non trouvé", 404);
            return;
        }

        $result = $this->service->create($candidat['id'], $typeDoc, $examenId);

        if (is_string($result)) {
            $response->error($result, 403);
        } else {
            $response->success($result, "Demande soumise avec succès");
        }
    }

    /**
     * GET /demandes/mes-demandes
     * Lister toutes les demandes du candidat connecté
     */
    public function myRequests(Request $request, Response $response, array $user): void
    {
        $db = DB::connection();
        $stmt = $db->prepare("SELECT id FROM candidats WHERE utilisateur_id = ?");
        $stmt->execute([$user['id']]);
        $candidat = $stmt->fetch();

        $list = $this->service->getForCandidat($candidat['id']);
        $response->success($list, "Liste de vos demandes récupérée");
    }

    /**
     * GET /demandes/{id}
     * Détail + historique statuts d'une demande
     */
    public function show(string $id, Response $response): void
    {
        $demande = $this->service->getById($id);

        if (!$demande) {
            $response->error("Demande introuvable", 404);
            return;
        }

        $response->success($demande, "Détail de la demande récupéré");
    }

    /**
     * PATCH /demandes/{id}/statut
     * Mettre à jour le statut (Admin)
     */
    public function updateStatus(string $id, Request $request, Response $response, array $user): void
    {
        $statut = $request->input('statut'); // en_attente, en_traitement, validé, rejeté
        $motif = $request->input('motif_rejet');

        if (!$statut) {
            $response->error("Le nouveau statut est requis", 400);
            return;
        }

        $updated = $this->service->updateStatus($id, $statut, $user['id'], $motif);

        if ($updated) {
            $response->success(null, "Statut mis à jour avec succès");
        } else {
            $response->error("Échec de la mise à jour du statut", 500);
        }
    }

    /**
     * GET /demandes
     * Lister toutes les demandes (filtrable par statut, date)
     * Rôle : Admin
     */
    public function index(Request $request, Response $response): void
    {
        $filters = [
            'statut' => $request->query('statut'),
            'date'   => $request->query('date')
        ];

        $list = $this->service->getAllForAdmin($filters);
        $response->success($list, "Liste globale des demandes récupérée");
    }
}