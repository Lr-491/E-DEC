<?php

namespace App\core;

/**
 * Classe Request - Coeur de l'API E-DEC
 * Gère l'extraction des données GET, POST, JSON et FILES
 */
class Request
{
    public array $get = [];
    public array $post = [];
    public array $server = [];
    public array $files = [];
    private ?array $jsonCache = null;

    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
        $this->files = $_FILES;
    }

    /**
     * Retourne la méthode HTTP (GET, POST, PATCH, etc.)
     */
    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    /**
     * Retourne l'URI nettoyée (sans le base path)
     */
    public function uri(): string
    {
        $path = parse_url($this->server['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

        // Strip de tous les préfixes possibles
        $prefixes = [
            '/e-dec-backend/public/index.php',
            '/e-dec-backend/public',
        ];

        foreach ($prefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
                break;
            }
        }

        return '/' . ltrim($path, '/');
    }
    /**
     * Récupère un header HTTP
     */
    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        
        // Cas particulier pour Content-Type qui n'a pas toujours le préfixe HTTP_
        if ($name === 'Content-Type' && isset($this->server['CONTENT_TYPE'])) {
            return $this->server['CONTENT_TYPE'];
        }

        return $this->server[$key] ?? null;
    }

    /**
     * Décode le corps JSON (Indispensable pour les APIs F2 et F3)
     */
    public function json(): array
    {
        if ($this->jsonCache !== null) {
            return $this->jsonCache;
        }

        $raw = file_get_contents('php://input');
        if (!$raw) {
            return $this->jsonCache = [];
        }

        $data = json_decode($raw, true);
        return $this->jsonCache = (json_last_error() === JSON_ERROR_NONE && is_array($data)) ? $data : [];
    }

    /**
     * Récupère une donnée d'entrée (JSON ou POST)
     */
    public function input(string $key = null, $default = null)
    {
        $contentType = $this->header('Content-Type') ?? '';
        
        // Détection automatique du format d'entrée
        $data = str_contains($contentType, 'application/json') ? $this->json() : $this->post;

        if ($key === null) return $data;

        return $data[$key] ?? $default;
    }

    /**
     * Récupère les paramètres de l'URL (?annee=2025)
     */
    public function query(string $key = null, $default = null)
    {
        if ($key === null) return $this->get;
        return $this->get[$key] ?? $default;
    }

    /**
     * Récupère un fichier uploadé (OBLIGATOIRE pour F1 : Import CSV)
     */
    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }
}