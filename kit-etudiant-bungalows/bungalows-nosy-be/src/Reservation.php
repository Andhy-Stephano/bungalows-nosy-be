<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

final class Reservation
{
    /**
     * R15 - Enregistre une réservation de façon sûre.
     * La vérification de disponibilité et l'insertion se font dans la même transaction.
     * BEGIN IMMEDIATE + COMMIT/ROLLBACK dans tous les cas.
     *
     * @param array $donnees id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, jour
     * @return int id de la réservation créée
     */
    public static function enregistrer(PDO $db, array $donnees): int
    {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $conflits = Disponibilite::nombreConflits(
                $db,
                (int) $donnees['id_bungalow'],
                (string) $donnees['arrivee'],
                (string) $donnees['depart']
            );

            if ($conflits > 0) {
                throw new RuntimeException('Bungalow déjà occupé sur cette période.');
            }

            $stmt = $db->prepare(
                "INSERT INTO reservation (
                    id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                    statut, net, taxe, verse, cree_le
                ) VALUES (
                    :id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                    'CONFIRMEE', :net, :taxe, :verse, :cree_le
                )"
            );

            $stmt->execute([
                ':id_bungalow' => (int) $donnees['id_bungalow'],
                ':nom_client' => trim((string) $donnees['nom_client']),
                ':email' => trim((string) $donnees['email']),
                ':arrivee' => (string) $donnees['arrivee'],
                ':depart' => (string) $donnees['depart'],
                ':adultes' => (int) $donnees['adultes'],
                ':enfants' => (int) $donnees['enfants'],
                ':net' => (int) $donnees['net'],
                ':taxe' => (int) $donnees['taxe'],
                ':verse' => (int) $donnees['verse'],
                ':cree_le' => (string) $donnees['jour'],
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            return $id;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
