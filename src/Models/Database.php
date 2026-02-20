<?php
namespace App\Models;

use PDO;
use PDOException;

class Database {
    // Cette variable statique va garder la connexion en mémoire
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO {
        // Si la connexion n'existe pas encore, on la crée
        if (self::$pdo === null) {
            try {
                // On lit le fichier .env qui se trouve 2 dossiers plus haut (à la racine)
                $env = parse_ini_file(__DIR__ . '/../../.env');

                // Si le fichier .env est introuvable, on bloque tout pour éviter les bugs
                if ($env === false) {
                    die("Erreur : Impossible de lire le fichier .env");
                }

                // On construit le DSN dynamiquement
                $dsn = "mysql:host=" . $env['DB_HOST'] . ";port=" . $env['DB_PORT'] . ";dbname=" . $env['DB_NAME'] . ";charset=utf8mb4";
                $user = $env['DB_USER'];
                $pass = $env['DB_PASS'];

                // On instancie PDO avec des options de sécurité et de formatage (FETCH_ASSOC)
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                die("Erreur de base de données : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}