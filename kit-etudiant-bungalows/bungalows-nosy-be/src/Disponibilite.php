<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Vérifie la disponibilité d'un bungalow (R2).
 * Une seule requête SQL compte les conflits (réservations CONFIRMEE + fermetures).
 */
final class Disponibilite
{
    /**
     * Retourne le nombre de conflits sur la période [arrivee, depart).
     * $ignorerReservationId permet d'ignorer une réservation précise (utile pour une modification).
     */
    public static function nombreConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): int {
        $sql = '
            SELECT (
                SELECT COUNT(*)
                FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = \'CONFIRMEE\'
                  AND arrivee < :depart
                  AND :arrivee < depart
                  AND (:ignorer_id IS NULL OR id != :ignorer_id2)
            ) + (
                SELECT COUNT(*)
                FROM fermeture
                WHERE id_bungalow = :id_bungalow2
                  AND debut < :depart2
                  AND :arrivee2 < fin
            ) AS conflits
        ';

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':id_bungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
            ':ignorer_id' => $ignorerReservationId,
            ':ignorer_id2' => $ignorerReservationId,
            ':id_bungalow2' => $idBungalow,
            ':depart2' => $depart,
            ':arrivee2' => $arrivee,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /** Retourne true si le bungalow est libre sur la période demandée. */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): bool {
        return self::nombreConflits($db, $idBungalow, $arrivee, $depart, $ignorerReservationId) === 0;
    }
}
