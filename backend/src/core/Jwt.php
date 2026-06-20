<?php

namespace App\core;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;
use Exception;

/**
 * Service JWT - Sécurité des sessions E-DEC
 * Conforme à la feuille de route technique (Section 5.1)
 */
class Jwt
{
    private const ALGO = 'HS256';

    /**
     * Récupère la clé secrète depuis l'environnement (Règle 5.1)
     */
    private static function secret(): string
    {
        return $_ENV['JWT_SECRET'] ?? 'e-dec-default-very-secure-key-change-me';
    }

    /**
     * Encode un payload en token JWT
     * Définit automatiquement iat, nbf et exp (8 heures)
     */
    public static function encode(array $payload): string
    {
        $constants = include __DIR__ . '/../config/constants.php';
        
        $now = time();
        $expiry = $now + ($constants['JWT_EXPIRY'] ?? 28800); // 8h par défaut (Feuille de route p.7)

        // Structure standard du payload
        $defaultPayload = [
            'iat' => $now,           // Heure de création
            'nbf' => $now,           // Pas valide avant maintenant
            'exp' => $expiry         // Heure d'expiration
        ];

        $finalPayload = array_merge($defaultPayload, $payload);

        return FirebaseJWT::encode($finalPayload, self::secret(), self::ALGO);
    }

    /**
     * Décode et vérifie la validité d'un token
     * @throws Exception Si le token est expiré ou si la signature est invalide
     */
    public static function decode(string $token): array
    {
        try {
            // Décodage avec vérification stricte de l'algorithme
            $decoded = FirebaseJWT::decode($token, new Key(self::secret(), self::ALGO));

            // Conversion de stdClass en tableau associatif pour les contrôleurs
            return json_decode(json_encode($decoded), true);

        } catch (Exception $e) {
            // On capture l'erreur pour la transmettre proprement au Middleware
            error_log("JWT Decode Error: " . $e->getMessage());
            throw new Exception("Session invalide ou expirée.");
        }
    }
}