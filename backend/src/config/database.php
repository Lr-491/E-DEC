<?php

/**
 * Configuration de la base de données E-DEC
 * Aligné sur le Sprint 1 : Connexion PDO PostgreSQL
 */

return [
    // L'adresse du serveur (127.0.0.1 en local, l'IP du VPS en production)
    'host'     => $_ENV['DB_HOST'] ?? '127.0.0.1',
    
    // Port standard PostgreSQL 15
    'port'     => $_ENV['DB_PORT'] ?? '5432',
    
    // Nom de la base de données nationale
    'dbname'   => $_ENV['DB_NAME'] ?? 'ed_dbec',
    
    // Utilisateur (Postgres par défaut sur XAMPP)
    'user'     => $_ENV['DB_USER'] ?? 'postgres',
    
    // Mot de passe extrait de manière sécurisée du .env
    'password' => $_ENV['DB_PASSWORD'] ?? 'postgres',
    
    /**
     * Options optionnelles de connexion
     * Utile pour forcer l'encodage ou définir le schéma par défaut
     */
    'options'  => [
        'charset' => 'utf8',
        'schema'  => 'public'
    ]
];