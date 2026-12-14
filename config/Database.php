<?php

/**
 * Connexió a MySQL amb PDO (patró Singleton).
 * Només existeix una connexió durant tota la petició.
 */
class Database
{
    // Dades de connexió (canvia-les segons el teu entorn)
    private const HOST = 'localhost';
    private const DB_NAME = 'mini_mvc';
    private const USER = 'root';
    private const PASSWORD = 'mb2020mb';

    /** @var PDO|null Connexió única */
    private static ?PDO $connection = null;

    /** Constructor privat: impedeix crear instàncies amb new. */
    private function __construct()
    {
    }

    /** Impedeix clonar la instància. */
    private function __clone()
    {
    }

    /**
     * Retorna la connexió PDO (la crea la primera vegada).
     */
    public static function getInstance(): PDO
    {
        if (self::$connection === null) {
            try {
                $dsn = 'mysql:host=' . self::HOST .
                       ';dbname=' . self::DB_NAME .
                       ';charset=utf8mb4';

                self::$connection = new PDO($dsn, self::USER, self::PASSWORD);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die('Error de connexió: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
