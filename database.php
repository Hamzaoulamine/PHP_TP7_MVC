<?php
// database.php — crée la base, la table et les livres de test
// À lancer une fois : http://localhost/biblio-mvc/database.php

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS biblio_mvc
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE biblio_mvc');

    $pdo->exec('CREATE TABLE IF NOT EXISTS livre (
        id      INT AUTO_INCREMENT PRIMARY KEY,
        titre   VARCHAR(150) NOT NULL,
        auteur  VARCHAR(100) NOT NULL,
        annee   YEAR NULL,
        cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )');

    // On n'insère les livres que si la table est vide (pas de doublons)
    if ((int) $pdo->query('SELECT COUNT(*) FROM livre')->fetchColumn() === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO livre (titre, auteur, annee) VALUES (:titre, :auteur, :annee)'
        );
        $livres = [
            ['titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'annee' => 1943],
            ['titre' => "L'Alchimiste",    'auteur' => 'Paulo Coelho',             'annee' => 1988],
            ['titre' => 'Clean Code',      'auteur' => 'Robert C. Martin',         'annee' => 2008],
        ];
        foreach ($livres as $livre) {
            $stmt->execute($livre);
        }
    }

    echo 'Base de données prête !';
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erreur de base de données : ' . htmlspecialchars($e->getMessage()));
}
