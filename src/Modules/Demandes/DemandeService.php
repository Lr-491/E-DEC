<?php

namespace App\Modules\Demandes;

use App\core\DB;

class DemandeService
{
    /**
     * POST /demandes
     * Crée une nouvelle demande après vérification de réussite (F2)
     */
    public function create(string $candidatId, string $typeDoc, string $examenId): array|string
    {
        $db = DB::connection();

        // 1. Vérification : Le candidat a-t-il réussi cet examen ? (Règle métier F2)
        $sqlCheck = "SELECT admis FROM resultats 
                     WHERE candidat_id = :cId AND examen_id = :eId";
        $stmtCheck = $db->prepare($sqlCheck);
        $stmtCheck->execute(['cId' => $candidatId, 'eId' => $examenId]);
        $resultat = $stmtCheck->fetch();

        if (!$resultat || !$resultat['admis']) {
            return "Échec : Vous ne pouvez pas demander de document pour un examen non réussi.";
        }

        // 2. Vérification doublon : Pas de demande active pour le même type de document
        $sqlDup = "SELECT id FROM demandes 
                   WHERE candidat_id = :cId AND type_document = :type AND statut NOT IN ('validé', 'rejeté')";
        $stmtDup = $db->prepare($sqlDup);
        $stmtDup->execute(['cId' => $candidatId, 'type' => $typeDoc]);
        if ($stmtDup->fetch()) {
            return "Une demande pour ce document est déjà en cours de traitement.";
        }

        // 3. Insertion conforme à la Table 4.5
        $sql = "INSERT INTO demandes (id, candidat_id, type_document, statut) 
                VALUES (gen_random_uuid(), :cId, :type, 'en_attente') RETURNING id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'cId'  => $candidatId,
            'type' => $typeDoc
        ]);

        return ['id' => $stmt->fetch()['id']];
    }

    /**
     * GET /demandes/mes-demandes
     * Liste les demandes d'un candidat spécifique
     */
    public function getForCandidat(string $candidatId): array
    {
        $db = DB::connection();
        $sql = "SELECT * FROM demandes WHERE candidat_id = :id ORDER BY created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $candidatId]);
        return $stmt->fetchAll();
    }

    /**
     * GET /demandes/{id}
     * Récupère le détail d'une demande avec infos candidat
     */
    public function getById(string $id): ?array
    {
        $db = DB::connection();
        $sql = "SELECT d.*, c.nom, c.prenom, c.code_candidat 
                FROM demandes d
                JOIN candidats c ON d.candidat_id = c.id
                WHERE d.id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * PATCH /demandes/{id}/statut
     * Met à jour le statut d'une demande (Admin)
     */
    public function updateStatus(string $id, string $statut, string $adminId, ?string $motif = null): bool
    {
        $db = DB::connection();
        $sql = "UPDATE demandes 
                SET statut = :statut, traite_par = :adminId, motif_rejet = :motif, updated_at = NOW() 
                WHERE id = :id";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'statut'  => $statut,
            'adminId' => $adminId,
            'motif'   => $motif,
            'id'      => $id
        ]);
    }

    /**
     * GET /demandes
     * Liste toutes les demandes avec filtres dynamiques (statut, date)
     */
    public function getAllForAdmin(array $filters = []): array
    {
        $db = DB::connection();
        $query = "SELECT d.*, c.nom, c.prenom, c.code_candidat 
                  FROM demandes d
                  JOIN candidats c ON d.candidat_id = c.id";
        
        $conditions = [];
        $params = [];

        if (!empty($filters['statut'])) {
            $conditions[] = "d.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['date'])) {
            $conditions[] = "DATE(d.created_at) = :date";
            $params['date'] = $filters['date'];
        }

        if ($conditions) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY d.created_at ASC";

        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}