<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /**
     * R1 : dates réelles AAAA-MM-JJ, arrivée pas dans le passé, départ strictement après l'arrivée.
     * Si une date est invalide, seul ce refus est retourné.
     *
     * @return list<string>
     */
    public static function verifierDates(string $arrivee, string $depart, string $jour): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Date invalide : utilisez le format AAAA-MM-JJ et une date réelle.'];
        }

        $erreurs = [];
        if ($arrivee < $jour) {
            $erreurs[] = "Arrivée refusée : la date d'arrivée est dans le passé.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "Dates refusées : le départ doit être strictement après l'arrivée.";
        }

        return $erreurs;
    }

    /**
     * R4 : 30 nuits au plus, au moins un adulte.
     *
     * @return list<string>
     */
    public static function verifierDureeEtAdultes(string $arrivee, string $depart, int $adultes): array
    {
        $erreurs = [];
        if ($adultes < 1) {
            $erreurs[] = 'Demande refusée : il faut au moins un adulte.';
        }

        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > 30) {
            $erreurs[] = 'Durée refusée : un séjour dure 30 nuits au plus.';
        }

        return $erreurs;
    }

    /**
     * R3 : adultes + enfants/2 (arrondi à l'entier supérieur) ne dépasse pas la capacité.
     *
     * @return list<string>
     */
    public static function verifierCapacite(int $adultes, int $enfants, int $capacite): array
    {
        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > $capacite) {
            return [
                'Capacité refusée : ' . $places . ' place(s) demandée(s) pour ' . $capacite . ' place(s).',
            ];
        }

        return [];
    }
}
