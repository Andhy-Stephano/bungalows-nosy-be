<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    /**
     * R8 - Remise de longue durée.
     * 10 % dès 7 nuits, 15 % dès 14 nuits.
     */
    public static function longueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    /**
     * R9 - Nombre de séjours terminés pour un client.
     * Un séjour terminé = réservation CONFIRMEE dont le départ est <= jour.
     * Le courriel identifie le client (majuscules/espaces ignorés).
     */
    public static function nombreSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE statut = 'CONFIRMEE'
                  AND depart <= :jour
                  AND LOWER(TRIM(email)) = LOWER(TRIM(:email))";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':jour' => $jour,
            ':email' => $email,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * R9 - Remise de fidélité.
     * 5 % à partir de 2 séjours terminés, 8 % à partir de 5.
     * Non applicable si au moins une nuit du séjour est en haute saison.
     */
    public static function pourcentageFidelite(int $nbSejoursTermines, bool $sejourEnHauteSaison): int
    {
        if ($sejourEnHauteSaison) {
            return 0;
        }
        if ($nbSejoursTermines >= 5) {
            return 8;
        }
        if ($nbSejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }
}
