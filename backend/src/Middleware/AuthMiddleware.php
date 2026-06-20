<?php

namespace App\Middleware;

use App\Core\Jwt;
use App\Core\Request;

/**
 * Middleware d'Authentification (Sprint 1 / J1-J5)
 * Sécurise les accès aux endpoints sensibles (F1, F2, F3)
 */
class AuthMiddleware
{
    /**
     * Vérifie l'identité de l'appelant
     * @return array ['ok' => bool, 'user' => array, 'message' => string]
     */
    public function handle(Request $request): array
    {
        $token = null;

        // 1. RÈGLE DE SÉCURITÉ 5.1 : Lecture prioritaire du Cookie HttpOnly
        if (isset($_COOKIE['jwt'])) {
            $token = $_COOKIE['jwt'];
        } 
        // 2. Repli sur le Header (Accepté pour les tests techniques / Postman)
        else {
            $header = $request->header('Authorization');
            if ($header && str_starts_with($header, 'Bearer ')) {
                $token = trim(substr($header, 7));
            }
        }

        // Si aucun jeton n'est présent
        if (!$token) {
            return [
                'ok' => false, 
                'message' => 'Accès refusé : session absente ou expirée'
            ];
        }

        try {
            // Décodage via la bibliothèque firebase/php-jwt (via notre classe Core)
            $payload = Jwt::decode($token);

            // Vérification de l'intégrité du payload (Table 4.1 : id, email, role)
            if (!isset($payload['id'], $payload['email'], $payload['role'])) {
                return [
                    'ok' => false, 
                    'message' => 'Structure du jeton invalide (corrompu)'
                ];
            }

            // Vérification du rôle (conforme aux valeurs du schéma DB)
            $rolesValides = ['candidat', 'admin', 'verificateur'];
            if (!in_array($payload['role'], $rolesValides)) {
                return [
                    'ok' => false, 
                    'message' => 'Rôle utilisateur non reconnu'
                ];
            }

            // Tout est valide
            return [
                'ok' => true, 
                'user' => $payload
            ];

        } catch (\Throwable $e) {
            // Enregistrement de l'erreur dans les logs du serveur (XAMPP/logs/error.log)
            error_log("E-DEC Auth Failure: " . $e->getMessage());
            
            return [
                'ok' => false, 
                'message' => 'Session invalide ou expirée'
            ];
        }
    }
}