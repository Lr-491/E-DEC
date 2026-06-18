<?php

/**
 * Chargeur de variables d'environnement (.env)
 * Fondations du projet E-DEC - Sprint 1
 */

// Localisation du fichier .env à la racine (2 niveaux au-dessus de src/config)
$envFile = dirname(__DIR__, 2) . '/.env';

// Si le fichier n'existe pas, on arrête (le projet ne peut pas fonctionner sans config)
if (!is_file($envFile)) {
    return;
}

// Lecture ligne par ligne en ignorant les lignes vides
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if ($lines === false) {
    return;
}

foreach ($lines as $line) {
    $line = trim($line);

    // 1. Ignorer les commentaires et les lignes vides
    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }

    // 2. Découpage sécurisé (on ne coupe qu'au premier "=")
    if (!str_contains($line, '=')) {
        continue;
    }

    [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
    $name = trim($name);
    $value = trim($value);

    if (empty($name)) {
        continue;
    }

    // 3. Nettoyage des guillemets (Règle de robustesse)
    // Supprime les " ou ' entourant la valeur (ex: DB_PASS="root" -> root)
    if (preg_match('/^([\'"])(.*)\1$/', $value, $matches)) {
        $value = $matches[2];
    }

    // 4. Population des superglobales PHP
    // On ne surcharge pas si la variable existe déjà au niveau système (priorité OS)
    if (!array_key_exists($name, $_ENV)) {
        $_ENV[$name] = $value;
    }

    if (!array_key_exists($name, $_SERVER)) {
        $_SERVER[$name] = $value;
    }

    // Rendre disponible pour getenv()
    putenv("$name=$value");
}