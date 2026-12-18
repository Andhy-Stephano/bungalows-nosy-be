<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    /** R5 : coefficient de saison pour une nuit (100/120/150). */
    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);

        $haute = ($md >= '07-15' && $md <= '09-15')
            || ($md >= '12-15' && $md <= '12-31')
            || ($md >= '01-01' && $md <= '01-05');
        if ($haute) {
            return 150;
        }

        $moyenne = ($md >= '05-01' && $md <= '07-14')
            || ($md >= '09-16' && $md <= '11-30');
        if ($moyenne) {
            return 120;
        }

        return 100; // basse : 01-06..04-30 et 12-01..12-14
    }

    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === 150;
    }
}
