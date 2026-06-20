<?php

namespace App\Middleware;

/**
 * Middleware CORS (Cross-Origin Resource Sharing)
 * Indispensable pour la communication entre e-dec-frontend et e-dec-backend.
 * Conforme à la Règle de Sécurité 5.1 (Support des Cookies HttpOnly)
 */
class CorsMiddleware
{
    /**
     * Configure les entêtes de sécurité pour les requêtes Cross-Origin
     */
    public function handle(): void
    {
        // 1. Récupération de l'origine de l'appelant (Portail Candidat ou Admin)
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '*';

        // 2. RÈGLE 5.1 : Autoriser l'envoi des Cookies JWT
        // Note : Si Credentials est 'true', Origin ne peut pas être '*'
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Credentials: true');

        // 3. Méthodes autorisées par le Router (Section 3 de la Roadmap)
        header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');

        // 4. Headers autorisés (Indispensable pour JSON et JWT)
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Cookie');

        // 5. Gestion des requêtes de pré-vérification (Preflight OPTIONS)
        // Les navigateurs envoient cette requête avant un POST ou PATCH
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            // Conforme à la réponse standard 204 (No Content)
            http_response_code(204);
            header('Content-Length: 0');
            header('Content-Type: text/plain');
            exit;
        }
    }
}