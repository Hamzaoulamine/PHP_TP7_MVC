<?php
// config/Database.php
class Database
{
    private const HOST = 'localhost';
    private const DB   = 'biblio_mvc';
    private const USER = 'root';
    private const PASS = ''; // vide par défaut sous XAMPP

    private static ?PDO $pdo = null; // une seule connexion partagée

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}
