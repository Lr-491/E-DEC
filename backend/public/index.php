<?php

/**
 * E-DEC - Front Controller
 * Point d'entrée unique de l'API conforme à la Feuille de Route (Sprint 1)
 */

// 1. Chargement de l'autoloader de Composer
// Gère le mapping App\ -> src/ et les libs (JWT, PHPMailer, TCPDF, QR Code)
$autoloadPath = __DIR__ . '/../vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur système : Autoloader introuvable. Exécutez "composer install".'
    ]);
    exit;
}

require_once $autoloadPath;

// 2. Chargement des variables d'environnement (.env)
// Initialise les accès PostgreSQL et les clés secrètes JWT
require_once __DIR__ . '/../src/config/load_env.php';

// 3. Lancement du Router
use App\core\Router;

try {
    $router = new Router();
    $router->dispatch();
} catch (\Throwable $e) {
    // Règle de sécurité : Ne jamais afficher d'erreurs PHP brutes en production
    // On capture tout (erreurs et exceptions) pour renvoyer du JSON propre
    header('Content-Type: application/json');
    http_response_code(500);
    
    $errorResponse = [
        'success' => false,
        'message' => 'Une erreur critique est survenue sur le serveur.'
    ];

    // En mode local, on affiche le détail pour le débug
    if (($_ENV['APP_ENV'] ?? 'production') === 'local') {
        $errorResponse['debug'] = [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ];
    }

    echo json_encode($errorResponse);
    exit;
}