<?php

namespace App\core;

use App\Middleware\AuthMiddleware;
use App\Middleware\CorsMiddleware;
use App\Modules\Auth\AuthController;
use App\Modules\Demandes\DemandeController;
use App\Modules\Diplomes\DiplomeController;
use App\Modules\Resultats\ResultatController;

class Router
{
    private const UUID_REGEX = '([a-f0-9-]{36})'; // Format UUID conforme PostgreSQL

    public function dispatch(): void
    {
        $request = new Request();
        $response = new Response();
        
        try {
            $cors = new CorsMiddleware();
            $cors->handle();

            if ($request->method() === 'OPTIONS') {
                $response->json(null, true, '', 204);
                return;
            }

            $route = $this->resolve($request);

            if ($route === null) {
                $response->error("Route non définie : " . $request->uri(), 404);
                return;
            }

            $route['handler']($request, $response);

        } catch (\Throwable $e) {
            error_log("Erreur API : " . $e->getMessage());
            $response->error("Erreur interne du serveur", 500);
        }
    }

    private function resolve(Request $request): ?array
    {
        $method = $request->method();
        $uri = $request->uri();
        $uuid = self::UUID_REGEX;

        // --- 3.1 AUTH (ROUTES PUBLIQUES & PRIVÉES) ---
        if ($method === 'POST' && $uri === '/auth/login') {
            return ['handler' => fn($req, $res) => (new AuthController())->login($req, $res)];
        }

        if ($method === 'GET' && $uri === '/') {
            return ['handler' => fn($req, $res) => $res->success(null, 'E-DEC backend is running')];
        }

        // Middleware de session (Règle 5.1)
        $auth = (new AuthMiddleware())->handle($request);

        if ($method === 'GET' && $uri === '/auth/me') {
            return ['handler' => function($req, $res) use ($auth) {
                if (!$auth['ok']) return $res->unauthorized();
                (new AuthController())->me($req, $res, $auth['user']);
            }];
        }

        if ($method === 'POST' && $uri === '/auth/logout') {
            return ['handler' => fn($req, $res) => (new AuthController())->logout($req, $res)];
        }

        // --- 3.2 RÉSULTATS (F1) ---
        if ($method === 'GET' && $uri === '/resultats') {
            return ['handler' => fn($req, $res) => (new ResultatController())->index($req, $res)];
        }

        if ($method === 'GET' && preg_match("#^/resultats/$uuid$#", $uri, $m)) {
            return ['handler' => function($req, $res) use ($auth, $m) {
                if (!$auth['ok']) return $res->unauthorized();
                (new ResultatController())->show($m[1], $res);
            }];
        }

        if ($method === 'POST' && $uri === '/resultats/import') {
            return ['handler' => function($req, $res) use ($auth) {
                if (!$auth['ok'] || $auth['user']['role'] !== 'admin') return $res->error("Accès Admin requis", 403);
                (new ResultatController())->import($req, $res);
            }];
        }

        // --- 3.3 DEMANDES (F2) ---
        if ($method === 'POST' && $uri === '/demandes') {
            return ['handler' => function($req, $res) use ($auth) {
                if (!$auth['ok']) return $res->unauthorized();
                (new DemandeController())->store($req, $res, $auth['user']);
            }];
        }

        if ($method === 'GET' && $uri === '/demandes/mes-demandes') {
            return ['handler' => function($req, $res) use ($auth) {
                if (!$auth['ok']) return $res->unauthorized();
                (new DemandeController())->myRequests($req, $res, $auth['user']);
            }];
        }

        if ($method === 'GET' && preg_match("#^/demandes/$uuid$#", $uri, $m)) {
            return ['handler' => function($req, $res) use ($auth, $m) {
                if (!$auth['ok']) return $res->unauthorized();
                (new DemandeController())->show($m[1], $res);
            }];
        }

        if ($method === 'GET' && $uri === '/demandes') {
            return ['handler' => function($req, $res) use ($auth) {
                if (!$auth['ok'] || $auth['user']['role'] !== 'admin') return $res->error("Accès Admin requis", 403);
                (new DemandeController())->index($req, $res);
            }];
        }

        if ($method === 'PATCH' && preg_match("#^/demandes/$uuid/statut$#", $uri, $m)) {
            return ['handler' => function($req, $res) use ($auth, $m) {
                if (!$auth['ok'] || $auth['user']['role'] !== 'admin') return $res->error("Accès Admin requis", 403);
                (new DemandeController())->updateStatus($m[1], $req, $res, $auth['user']);
            }];
        }

        // --- 3.4 DIPLÔMES (F3) ---
        if ($method === 'GET' && preg_match("#^/diplomes/$uuid/pdf$#", $uri, $m)) {
            return ['handler' => function($req, $res) use ($auth, $m) {
                if (!$auth['ok']) return $res->unauthorized();
                (new DiplomeController())->download($m[1], $res, $auth['user']);
            }];
        }

        if ($method === 'GET' && preg_match("#^/verify/([^/]+)$#", $uri, $m)) {
            return ['handler' => fn($req, $res) => (new DiplomeController())->verify($m[1], $res)];
        }

        if ($method === 'POST' && preg_match("#^/diplomes/generer/$uuid$#", $uri, $m)) {
            return ['handler' => function($req, $res) use ($auth, $m) {
                if (!$auth['ok'] || $auth['user']['role'] !== 'admin') return $res->error("Accès Admin requis", 403);
                (new DiplomeController())->generate($m[1], $req, $res);
            }];
        }

        return null;
    }
}