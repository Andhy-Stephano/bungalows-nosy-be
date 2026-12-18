<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    /** R6 : prix d'une nuit = base * saison% * weekEnd% / 10000, arrondi au plus proche. */
    public static function prixNuit(int $base, string $nuit): int
    {
        $coef = Saison::coefficient($nuit);
        $weekEnd = self::estWeekEnd($nuit) ? 120 : 100;
        $numerateur = $base * $coef * $weekEnd;
        return intdiv($numerateur + 5000, 10000);
    }

    /** R6 : majoration week-end si la nuit est vendredi ou samedi. */
    public static function estWeekEnd(string $nuit): bool
    {
        $jour = (int) Dates::lire($nuit)->format('N');
        return $jour === 5 || $jour === 6;
    }

    /**
     * R7 : séjour minimal selon les nuits.
     * 5 si une nuit entre 24/12 et 01/01 inclus ; sinon 3 si haute saison ; sinon 1.
     */
    public static function sejourMinimal(array $nuits): int
    {
        $aHaute = false;
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (Saison::estHaute($nuit)) {
                $aHaute = true;
            }
        }
        return $aHaute ? 3 : 1;
    }

    /** Détail nuit par nuit + sous-total. */
    public static function calculerNuits(int $base, array $nuits): array
    {
        $detail = [];
        $sousTotal = 0;
        foreach ($nuits as $nuit) {
            $prix = self::prixNuit($base, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }
        return ['detail' => $detail, 'sousTotal' => $sousTotal];
    }
}
