<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Model Tasca: accés a dades i lògica de negoci de la taula `tasques`.
 * Totes les consultes utilitzen sentències preparades de PDO.
 */
class Tasca
{
    /**
     * Retorna totes les tasques (la més nova primer).
     */
    public function getAll(): array
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->query("SELECT * FROM tasques ORDER BY id DESC");

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error en obtenir les tasques: " . $e->getMessage());
        }
    }

    /**
     * Busca una tasca per id. Retorna null si no existeix.
     */
    public function find(int $id): ?array
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("SELECT * FROM tasques WHERE id = :id");
            $stmt->execute(['id' => $id]);

            $tasca = $stmt->fetch(PDO::FETCH_ASSOC);

            return $tasca ?: null;
        } catch (PDOException $e) {
            die("Error en buscar la tasca: " . $e->getMessage());
        }
    }

    /**
     * Crea una tasca nova.
     */
    public function create(string $nom): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("INSERT INTO tasques (nom) VALUES (:nom)");

            return $stmt->execute(['nom' => $nom]);
        } catch (PDOException $e) {
            die("Error en crear la tasca: " . $e->getMessage());
        }
    }

    /**
     * Actualitza el nom d'una tasca existent.
     */
    public function update(int $id, string $nom): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE tasques SET nom = :nom WHERE id = :id");

            return $stmt->execute(['nom' => $nom, 'id' => $id]);
        } catch (PDOException $e) {
            die("Error en actualitzar la tasca: " . $e->getMessage());
        }
    }

    /**
     * Elimina una tasca per id.
     */
    public function delete(int $id): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("DELETE FROM tasques WHERE id = :id");

            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            die("Error en eliminar la tasca: " . $e->getMessage());
        }
    }
}
