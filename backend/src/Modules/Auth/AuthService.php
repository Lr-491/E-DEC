<?php

namespace App\Modules\Auth;

use App\core\DB;

/**
 * Service d'Authentification (Sprint 1)
 * Gère la sécurité et l'accès aux données utilisateurs
 */
class AuthService
{
    /**
     * Tente d'authentifier un utilisateur (Login)
     * Conforme aux règles de sécurité 5.1 et 5.2
     */
    public function attempt(string $email, string $password): array|false
    {
        $db = DB::connection();

        // 1. Recherche par email avec jointure pour récupérer l'identité complète (F1/F2)
        // Jointure entre Table 4.1 (utilisateurs) et Table 4.2 (candidats)
        $sql = "SELECT u.id, u.email, u.mot_de_passe, u.role, c.nom, c.prenom, c.code_candidat
                FROM utilisateurs u
                LEFT JOIN candidats c ON c.utilisateur_id = u.id
                WHERE u.email = :email";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // 2. Si l'utilisateur n'existe pas ou si le mot de passe est incorrect (BCRYPT)
        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            return false;
        }

        // 3. RÈGLE 5.1 : Ne jamais exposer le mot de passe, même haché, dans l'application
        unset($user['mot_de_passe']);

        return $user;
    }

    /**
     * Récupère un utilisateur par son ID (UUID)
     * Requis pour l'endpoint /auth/me et le AuthMiddleware (Section 3.1)
     */
    public function getById(string $id): array|false
    {
        $db = DB::connection();

        $sql = "SELECT u.id, u.email, u.role, c.nom, c.prenom, c.code_candidat 
                FROM utilisateurs u
                LEFT JOIN candidats c ON c.utilisateur_id = u.id
                WHERE u.id = :id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: false;
    }

    /**
     * Vérifie l'existence d'un compte (Utile pour la validation)
     */
    public function exists(string $email): bool
    {
        $db = DB::connection();
        $stmt = $db->prepare("SELECT 1 FROM utilisateurs WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return (bool)$stmt->fetch();
    }
}