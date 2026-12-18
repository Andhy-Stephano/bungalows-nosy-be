<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /**
     * R13/R14 : calcule la pénalité d'annulation.
     * $jourAnnulation = date d'annulation (paramètre).
     * Si la nuit d'arrivée est en haute saison, les seuils sont doublés (R14).
     *
     * @return array{joursAvant:int, pourcentage:int, penalite:int, remboursement:int, resteDu:int}
     */
    public static function calculer(string $arrivee, string $jourAnnulation, int $net, int $verse): array
    {
        $joursAvant = Dates::ecartJours($jourAnnulation, $arrivee);
        $hauteSaisonArrivee = Saison::estHaute($arrivee);

        $pourcentage = self::pourcentage($joursAvant, $hauteSaisonArrivee);
        $penalite = intdiv($net * $pourcentage + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'joursAvant' => $joursAvant,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'resteDu' => $resteDu,
        ];
    }

    /** R13/R14 : pourcentage de pénalité selon jours avant arrivée et saison d'arrivée. */
    public static function pourcentage(int $joursAvant, bool $hauteSaisonArrivee): int
    {
        if ($hauteSaisonArrivee) {
            if ($joursAvant >= 28) {
                return 0;
            }
            if ($joursAvant >= 14) {
                return 30;
            }
            if ($joursAvant >= 4) {
                return 70;
            }
            return 100;
        }

        if ($joursAvant >= 14) {
            return 0;
        }
        if ($joursAvant >= 7) {
            return 30;
        }
        if ($joursAvant >= 2) {
            return 70;
        }
        return 100;
    }
}
