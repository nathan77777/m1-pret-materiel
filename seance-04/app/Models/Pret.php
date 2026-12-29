<?php
namespace App\Models;

use App\Core\Database;
use Throwable;

class Pret
{
    private const DUREE_MAX_JOURS = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getPrets(int $idEquipement): array
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
        $stmt->execute([$idEquipement]);
        return $stmt->fetchAll();
    }

    // Prêts non rendus dont la date de retour prévue est dépassée, du plus ancien au plus récent
    // $date (AAAA-MM-JJ) sert aux tests ; par défaut, c'est la date du jour
    public static function enRetard(?string $date = null): array
    {
        $date ??= date('Y-m-d');
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation,
                    CAST(julianday(:date) - julianday(prets.date_retour_prevue) AS INTEGER) AS jours_retard
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL AND prets.date_retour_prevue < :date
             ORDER BY prets.date_retour_prevue, prets.id'
        );
        $stmt->execute([':date' => $date]);
        return $stmt->fetchAll();
    }

    // retourne la liste des erreurs (tableau vide si tout est valide)
    public static function valider(array $pret): array
    {
        $erreurs = [];

        if ($pret['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($pret['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if ($pret['date_sortie'] === '' || $pret['date_retour'] === '') {
            $erreurs[] = "Les deux dates sont obligatoires.";
        } elseif ($pret['date_retour'] < $pret['date_sortie']) {
            // Les dates sont au format AAAA-MM-JJ : on peut les comparer comme du texte
            $erreurs[] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
        } elseif ($pret['date_retour'] > date('Y-m-d', strtotime($pret['date_sortie'] . ' +' . self::DUREE_MAX_JOURS . ' days'))) {
            $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX_JOURS . ' jours.';
        }
        // On revérifie en base : la liste affichée a pu changer ou être modifiée
        if (!Equipement::estDisponible($pret['equipement_id'])) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    // Renvoie false si l'équipement n'est plus disponible
    public static function enregistrer(array $pret): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $stmt->execute([$pret['equipement_id']]);

            // si rowCount est 0, rien n'a été modifié : l'équipement n'est plus disponible
            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $pret['equipement_id'],
                $pret['emprunteur'],
                $pret['email'],
                $pret['date_sortie'],
                $pret['date_retour'],
                $pret['remarques'] === '' ? null : $pret['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (Throwable $ex) {
            // une requête a échoué, donc on annule tout
            $pdo->rollBack();
            throw $ex;
        }
    }

    // Renvoie false si le prêt est déjà rendu
    public static function rendre(array $pret): bool
    {
        $pdo = Database::connexion();
        // les deux UPDATE vont ensemble : soit les deux passent, soit aucun
        $pdo->beginTransaction();
        try {
            // IS NULL : on n'enregistre le retour que si le prêt n'est pas déjà rendu
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
            $stmt->execute([date('Y-m-d'), $pret['id']]);
            $rendu = $stmt->rowCount() === 1;

            if ($rendu) {
                $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
                $stmt->execute([$pret['equipement_id']]);
            }

            $pdo->commit();
            return $rendu;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
}
