<?php

namespace App\core;

/**
 * Classe de gestion des réponses API
 * Conforme à la section 3 du document technique E-DEC
 */
class Response
{
    /**
     * Envoie une réponse JSON standardisée
     * Format strict : { "success": bool, "data": array|null, "message": string }
     */
    public function json(array $data = null, bool $success = true, string $message = '', int $status = 200): void
    {
        // 1. Définition du code d'état HTTP
        http_response_code($status);

        // 2. Entête de contenu (Section 3 du guide)
        header('Content-Type: application/json; charset=utf-8');
        
        // Note : Les entêtes CORS sont gérés par le CorsMiddleware pour éviter les doublons
        // et permettre le support des Cookies (Règle 5.1).

        // 3. Construction de l'enveloppe (Contract API REST MVP)
        $response = [
            'success' => $success,
            'data'    => $data,
            'message' => $message
        ];

        // 4. Encodage sécurisé (gestion des accents et caractères spéciaux)
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        
        // 5. Arrêt propre du script pour éviter toute corruption du JSON (Section 5.3)
        exit;
    }

    /**
     * Succès (200 OK)
     */
    public function success(array $data = null, string $message = 'Opération réussie', int $status = 200): void
    {
        $this->json($data, true, $message, $status);
    }

    /**
     * Erreur générique (400, 404, 500)
     */
    public function error(string $message = 'Une erreur est survenue', int $status = 400, array $details = null): void
    {
        $this->json($details, false, $message, $status);
    }

    /**
     * Erreur d'Authentification (401) - Section 3.1
     */
    public function unauthorized(string $message = 'Authentification requise ou session expirée'): void
    {
        $this->error($message, 401);
    }

    /**
     * Erreur de Permission (403) - Requis pour le rôle Admin (F1, F2, F3)
     */
    public function forbidden(string $message = 'Accès refusé : privilèges insuffisants'): void
    {
        $this->error($message, 403);
    }
}