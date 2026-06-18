<?php

namespace App\Modules\Auth;

use App\core\Jwt;
use App\core\Request;
use App\core\Response;

/**
 * Contrôleur d'Authentification (Sprint 1)
 * Gère le cycle de vie de la session utilisateur
 */
class AuthController
{
    /**
     * POST /auth/login
     * Connexion candidat ou admin -> retourne JWT et place le cookie
     */
    public function login(Request $request, Response $response): void
    {
        // 1. Récupération et nettoyage des entrées
        $email = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');

        if (empty($email) || empty($password)) {
            $response->error("Email et mot de passe requis", 400);
            return;
        }

        // 2. Vérification en base de données via le Service (Règle 5.2 - BCRYPT)
        $service = new AuthService();
        $user = $service->attempt($email, $password);

        if (!$user) {
            $response->error("Identifiants incorrects ou compte inexistant", 401);
            return;
        }

        // 3. Préparation du JWT (Section 5.1 - Durée de vie : 8 heures)
        $payload = [
            'id'    => $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        $token = Jwt::encode($payload);

        // 4. RÈGLE DE SÉCURITÉ 5.1 : Stockage du JWT dans un cookie HttpOnly
        setcookie('jwt', $token, [
            'expires'  => time() + (8 * 3600), // Conforme aux 8 heures de la roadmap
            'path'     => '/',
            'domain'   => '', 
            'secure'   => false, // À passer à true lors du déploiement Nginx/HTTPS (Sprint 3)
            'httponly' => true,  // Protection contre le vol de session JS (XSS)
            'samesite' => 'Lax'
        ]);

        // 5. Réponse conforme au contrat d'API (Section 3.1)
        $response->success([
            'token' => $token,
            'user'  => [
                'id'    => $user['id'],
                'email' => $user['email'],
                'role'  => $user['role'],
                'nom'   => $user['nom'] ?? null,
                'prenom'=> $user['prenom'] ?? null
            ]
        ], "Authentification réussie");
    }

    /**
     * GET /auth/me
     * Retourne le profil de l'utilisateur connecté
     * Requis par la section 3.1 de la feuille de route
     */
    public function me(Request $request, Response $response, array $user): void
    {
        // Le middleware a déjà vérifié le token et injecté les données dans $user
        $response->success([
            'user' => $user
        ], "Profil utilisateur récupéré");
    }

    /**
     * POST /auth/logout
     * Invalide le token JWT en vidant le cookie
     */
    public function logout(Request $request, Response $response): void
    {
        // On expire le cookie immédiatement
        setcookie('jwt', '', time() - 3600, '/');
        
        $response->success(null, "Session clôturée avec succès");
    }
}