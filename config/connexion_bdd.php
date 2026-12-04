<?php
// Lecture des paramètres de connexion dans le fichier .env (à la racine du projet)
$fichierEnv = __DIR__ . '/../.env';

if (!is_file($fichierEnv)) {
    die('Fichier .env introuvable : copie .env.exemple en .env et renseigne tes identifiants MySQL.');
}

// INI_SCANNER_RAW : les caractères spéciaux des mots de passe ne sont pas interprétés
$env = parse_ini_file($fichierEnv, false, INI_SCANNER_RAW);

$hote        = $env['DB_HOST'] ?? 'localhost';
$base        = $env['DB_NAME'] ?? 'agence_immobiliere';
$utilisateur = $env['DB_USER'] ?? '';
$motdepasse  = $env['DB_PASS'] ?? '';

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motdepasse, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // vraies requêtes préparées côté serveur MySQL
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
