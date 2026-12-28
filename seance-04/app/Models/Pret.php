<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function getPrets(int $idEquipement): array|false
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$idEquipement]);
        return $stmt->fetchAll();
    }
}