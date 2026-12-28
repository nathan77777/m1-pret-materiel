<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }


    public static function tous(string $reference = ''): array
    {
        $pdo = Database::connexion();
        $stmt = null;
        if ($reference !== '') {
            $stmt = $pdo->prepare('SELECT * FROM equipements WHERE reference LIKE ? ORDER BY reference');
            $stmt->execute(['%' . $reference . '%']);
        } else {
            $stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference');
        }
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    public static function decompte(): array
    {
        $pdo = Database::connexion();
        return $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

}
