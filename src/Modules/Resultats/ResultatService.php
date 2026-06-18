<?php

namespace App\Modules\Resultats;

use App\core\DB;

class ResultatService
{
    /**
     * GET /resultats (Public)
     * Recherche résultats par code candidat et année.
     * Respecte la contrainte : seuls les examens publiés sont visibles.
     */
    public function search(string $code, int $annee): ?array
    {
        $db = DB::connection();

        $sql = "SELECT 
                    r.id, r.note_finale, r.mention, r.admis, r.centre_examen,
                    c.nom, c.prenom, c.code_candidat,
                    e.nom as examen_nom, e.type_examen, e.annee
                FROM resultats r
                JOIN candidats c ON r.candidat_id = c.id
                JOIN examens e ON r.examen_id = e.id
                WHERE c.code_candidat = :code 
                AND e.annee = :annee 
                AND e.publie = TRUE";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'code'  => $code,
            'annee' => $annee
        ]);

        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * POST /resultats/import (Admin)
     * Importation des résultats d'examen.
     * Utilise une transaction pour garantir l'intégrité (tout ou rien).
     */
    public function import(array $data): int
    {
        $db = DB::connection();
        $db->beginTransaction();

        try {
            $sql = "INSERT INTO resultats (id, candidat_id, examen_id, centre_examen, note_finale, mention, admis) 
                    VALUES (gen_random_uuid(), :candidat_id, :examen_id, :centre, :note, :mention, :admis)";
            $stmt = $db->prepare($sql);

            $count = 0;
            foreach ($data as $row) {
                $stmt->execute([
                    'candidat_id' => $row['candidat_id'],
                    'examen_id'   => $row['examen_id'],
                    'centre'      => $row['centre_examen'],
                    'note'        => $row['note_finale'],
                    'mention'     => $row['mention'],
                    'admis'       => $row['admis']
                ]);
                $count++;
            }

            $db->commit();
            return $count;
        } catch (\Exception $e) {
            $db->rollBack();
            error_log("Erreur Import F1 : " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * GET /resultats/{id} (Authentifié)
     * Récupère le détail d'un résultat spécifique par son UUID.
     */
    public function getById(string $id): ?array
    {
        $db = DB::connection();

        $sql = "SELECT r.*, c.nom, c.prenom, e.nom as examen_nom 
                FROM resultats r
                JOIN candidats c ON r.candidat_id = c.id
                JOIN examens e ON r.examen_id = e.id
                WHERE r.id = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();
        return $result ?: null;
    }
}