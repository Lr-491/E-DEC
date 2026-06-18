<?php
$host = '127.0.0.1';
$port = '5432';
$dbname = 'edec_db';
$user = 'postgres';
$password = 'postgres';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion PostgreSQL OK";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}