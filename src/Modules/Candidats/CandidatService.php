<?php

namespace App\Modules\Candidats;

use App\core\DB;

/**
 * Service de gestion des données Candidats
 * Conforme à la Table 4.2 du Schéma PostgreSQL
 */
class CandidatService
{
    /**
     * Récupère le profil complet (Identité + Compte)
     * Utile pour l'endpoint /auth/me (Section 3.1)
     */
    public function getByUserId(string $userId): ?array
    {
        $db = DB::connection();
        
        // Jointure conforme entre Table 4.1 (utilisateurs) et Table 4.2 (candidats)
        $sql = "SELECT 
                    c.id as candidat_id, 
                    c.code_candidat, 
                    c.nom, 
                    c.prenom, 
                    c.date_naissance, 
                    c.lieu_naissance, 
                    c.telephone, 
                    c.photo_url,
                    u.email,
                    u.role
                FROM candidats c
                JOIN utilisateurs u ON c.utilisateur_id = u.id
                WHERE u.id = :userId";
                
        $stmt = $db->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        
        return $stmt->fetch() ?: null;
    }

    /**
     * Recherche un candidat par son code officiel DEC
     * Utile pour le module F1 (Résultats)
     */
    public function getByCode(string $code): ?array
    {
        $db = DB::connection();
        
        $sql = "SELECT * FROM candidats WHERE code_candidat = :code";
        $stmt = $db->prepare($sql);
        $stmt->execute(['code' => $code]);
        
        return $stmt->fetch() ?: null;
    }

    /**
     * Met à jour les informations de contact (F2)
     * On limite volontairement aux champs non-officiels (Règle anti-fraude)
     */
    public function updateProfile(string $userId, array $data): bool
    {
        $db = DB::connection();

        // Seuls le téléphone et la photo sont modifiables par le citoyen
        // Le nom, prénom et code_candidat sont issus de la base DEC officielle
        $sql = "UPDATE candidats 
                SET telephone = :tel, photo_url = :photo
                WHERE utilisateur_id = :userId";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'tel'    => $data['telephone'] ?? null,
            'photo'  => $data['photo_url'] ?? null,
            'userId' => $userId
        ]);
    }
}