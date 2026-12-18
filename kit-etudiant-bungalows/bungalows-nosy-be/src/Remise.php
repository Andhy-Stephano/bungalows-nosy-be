<?php
declare(strict_types=1);

namespace Bungalows;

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
}
