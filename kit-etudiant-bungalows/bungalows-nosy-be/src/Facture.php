<?php
declare(strict_types=1);

namespace Bungalows;

final class Facture
{
    /**
     * R11 - Taxe de séjour.
     * 2000 Ar par adulte et par nuit, comptée sur les 7 premières nuits seulement.
     * Les enfants sont exonérés. La taxe n'est jamais remise.
     */
    public static function taxeSejour(int $adultes, int $nbNuits): int
    {
        $nuitsTaxees = min($nbNuits, 7);
        if ($nuitsTaxees < 0) {
            $nuitsTaxees = 0;
        }
        return 2000 * $adultes * $nuitsTaxees;
    }

    /**
     * R12 - Acompte.
     * 30 % du net (hors taxe), arrondi au millier d'ariary supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours (à la date du jour), le net entier est exigé.
     */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $montant30 = intdiv($net * 30 + 99, 100); // 30% (arrondi supérieur à l'ariary)
        $acompte = intdiv($montant30 + 999, 1000) * 1000; // arrondi au millier supérieur

        if ($acompte > $net) {
            return $net;
        }

        return $acompte;
    }
}
