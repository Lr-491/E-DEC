<?php

namespace App\core;

// Sécurité : Charger l'environnement avant tout accès DB
require_once __DIR__ . '/../config/load_env.php';

/**
 * Classe de gestion de la base de données (Singleton)
 * Conforme aux spécifications techniques E-DEC - PHP 8.2 Natif
 */
class DB
{
    private static ?\PDO $instance = null;

    /**
     * Retourne l'instance unique de connexion PDO
     * @return \PDO
     * @throws \RuntimeException
     */
    public static function connection(): \PDO
    {
        if (self::$instance === null) {
            // 1. Récupération de la configuration
            $configPath = __DIR__ . '/../config/database.php';
            
            if (!file_exists($configPath)) {
                throw new \RuntimeException("Fichier de configuration database.php manquant.");
            }

            $config = include $configPath;

            // 2. Construction du DSN pour PostgreSQL
            // On force l'encodage client en UTF8 pour éviter les problèmes d'accents sur les diplômes
            $dsn = sprintf(
                "pgsql:host=%s;port=%s;dbname=%s;options='--client_encoding=UTF8'",
                $config['host'] ?? 'localhost',
                $config['port'] ?? '5432',
                $config['dbname'] ?? ''
            );

            try {
                // 3. Initialisation de PDO avec options de sécurité
                self::$instance = new \PDO(
                    $dsn,
                    $config['user'] ?? 'postgres',
                    $config['password'] ?? 'postgres',
                    [
                        // Force PDO à jeter des exceptions en cas d'erreur (Critique pour MVP)
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        
                        // Retourne les données sous forme de tableau associatif (plus simple pour le backend)
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        
                        // Désactive l'émulation pour utiliser les vraies requêtes préparées de PostgreSQL
                        // Cela empêche certaines injections SQL complexes
                        \PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (\PDOException $e) {
                // On log l'erreur réelle en interne mais on affiche un message propre
                error_log("Erreur de connexion E-DEC : " . $e->getMessage());
                throw new \RuntimeException("Impossible de se connecter à la base de données nationale.");
            }
        }

        return self::$instance;
    }
}