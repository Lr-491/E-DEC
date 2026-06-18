<?php

namespace App\Modules\Diplomes;

use App\core\DB;

class DiplomeService
{
    /**
     * GET /diplomes/{id}/pdf
     * Récupère un diplôme spécifique pour un utilisateur donné (Sécurité)
     */
    public function getByIdForUser(string $diplomeId, string $userId): ?array
    {
        $db = DB::connection();
        $sql = "SELECT d.*, c.code_candidat 
                FROM diplomes d
                JOIN candidats c ON d.candidat_id = c.id
                WHERE d.id = :dId AND c.utilisateur_id = :uId AND d.valide = TRUE";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['dId' => $diplomeId, 'uId' => $userId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Utilisé par DiplomeController@generate
     * Récupère toutes les infos (Candidat, Examen, Demande) pour remplir le PDF
     */
    public function getCompleteDataForDiploma(string $demandeId): ?array
    {
        $db = DB::connection();
        $sql = "SELECT 
                    d.id as demande_id, d.type_document,
                    c.id as candidat_id, c.nom, c.prenom, c.code_candidat, c.date_naissance, c.lieu_naissance,
                    u.email,
                    e.nom as examen_nom, e.annee, e.type_examen,
                    gen_random_uuid() as token_qr -- Pré-génération du token pour le QR
                FROM demandes d
                JOIN candidats c ON d.candidat_id = c.id
                JOIN utilisateurs u ON c.utilisateur_id = u.id
                JOIN resultats r ON r.candidat_id = c.id
                JOIN examens e ON r.examen_id = e.id
                WHERE d.id = :id AND d.statut != 'rejeté'
                LIMIT 1";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $demandeId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * POST /diplomes/generer/{demande_id}
     * Finalise l'enregistrement, calcule le HASH et valide la demande (Règle 5.2)
     */
    public function finalizeDiplome(string $demandeId, string $pdfContent, string $pdfUrl): array
    {
        $db = DB::connection();
        $db->beginTransaction();

        try {
            // 1. Récupération des IDs
            $stmt = $db->prepare("SELECT candidat_id FROM demandes WHERE id = ?");
            $stmt->execute([$demandeId]);
            $demande = $stmt->fetch();

            // 2. Calcul du HASH SHA-256 (OBLIGATOIRE - Règle 5.2)
            $hash = hash('sha256', $pdfContent);

            // 3. Insertion dans 'diplomes' (Table 4.6)
            $sql = "INSERT INTO diplomes (id, demande_id, candidat_id, hash_sha256, pdf_url, date_emission, valide) 
                    VALUES (gen_random_uuid(), :dId, :cId, :hash, :url, CURRENT_DATE, TRUE) 
                    RETURNING id, token_qr";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'dId'  => $demandeId,
                'cId'  => $demande['candidat_id'],
                'hash' => $hash,
                'url'  => $pdfUrl
            ]);
            $result = $stmt->fetch();

            // 4. Mise à jour de la demande -> statut 'validé'
            $db->prepare("UPDATE demandes SET statut = 'validé', updated_at = NOW() WHERE id = ?")
               ->execute([$demandeId]);

            $db->commit();
            return $result;

        } catch (\Exception $e) {
            $db->rollBack();
            error_log("Erreur FinalizeDiplome : " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * GET /verify/{token}
     * Vérification publique via QR Code (F3)
     */
    public function getByToken(string $token): ?array
    {
        $db = DB::connection();
        $sql = "SELECT 
                    d.date_emission, d.valide, d.hash_sha256,
                    c.nom, c.prenom, c.code_candidat,
                    e.nom as examen_nom, e.annee
                FROM diplomes d
                JOIN candidats c ON d.candidat_id = c.id
                JOIN demandes dem ON d.demande_id = dem.id
                JOIN resultats r ON r.candidat_id = c.id
                JOIN examens e ON r.examen_id = e.id
                WHERE d.token_qr = :token";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['token' => $token]);
        return $stmt->fetch() ?: null;
    }
}