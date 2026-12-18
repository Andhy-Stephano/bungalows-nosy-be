# Notes du binôme

**Binôme :** Andhy Stephano RANDRIALALATIANA (A) et Midera Nieferana RABEMANANJATO (B)
**Groupe / classe :** P18B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates, capacité, durée et adulte (R1, R3, R4), route POST /devis, jeux d'essai 1 à 8 | Disponibilite (R2) avec requete SQL unique (conflits CONFIRMEE + fermetures), parametre pour ignorer une reservation, explication du chevauchement, jeux d'essai 9 a 15, Q2 |
| 2 | Saisons, prix d'une nuit, séjour minimal (R5 à R7), complétion de POST /devis et affichage du devis, jeux d'essai de prix | Remises (R8 a R10), taxe de sejour et acompte (R11, R12), jeux d'essai B a G, Q4 |
| 3 | Annulation (R13, R14), route POST /annuler/@id, jeux d'essai d'annulation, table de décision | Reservation transactionnelle (R15, BEGIN IMMEDIATE), route POST /reserver, concurrence.php, jeux d'essai reservation/concurrence, Q6 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Dates.php` : outils de dates fournis (lecture stricte AAAA-MM-JJ, écart en jours, liste des nuits).
- `Base.php` : connexion SQLite fournie.
- `Validation.php` : contrôles de la demande (R1, R3, R4) : dates valides, capacité, durée, au moins un adulte.
- `Disponibilite.php` : vérification des conflits de période (R2) par requête SQL paramétrée.
- `Saison.php` : calcul du coefficient de saison d'une nuit (R5).
- `Tarif.php` : prix d'une nuit, sous-total, séjour minimal, taxe et acompte (R6, R7, R11, R12).
- `Remise.php` : calcul des remises et choix de la plus forte (R8 à R10).
- `Facture.php` : calcul de la taxe de séjour et de l'acompte (R11, R12).
- `Reservation.php` : enregistrement sûr d'une réservation en transaction (R15).
- `Annulation.php` : calcul de la pénalité, du remboursement et du reste dû (R13, R14).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date invalide `2027-02-30` | Refus immédiat, seul message de date invalide affiché | Test php -r sur Validation::verifierDates + essai curl (champ date) |
| 2 | R3 | 2 adultes + 5 enfants dans Vanille (4 places) | Refus capacité (2 + arrondi sup de 5/2 = 5 places) | Test php -r verifierCapacite(2,5,4) => refus |
| 3 | R4 | Départ = arrivée (0 nuit) | Refus car le départ doit être strictement après l'arrivée | Test php -r verifierDates + verifierDureeEtAdultes |
| 4 | R7 | 24 -> 27 décembre 2027 (3 nuits) avec nuit en période Noël | Refus : minimum 5 nuits car une nuit tombe entre 24/12 et 01/01 | Test php -r sejourMinimal(['2027-12-24','2027-12-25','2027-12-26']) = 5 |
| 5 | R6/R10 | Prix week-end et remise avec arrondi (0,5 vers le haut) | Aucun float : calcul en entiers avec intdiv(... + moitié, diviseur) | Tests php -r prixNuit (216000/324000) et remise 10% de 1332000 = 133200 |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % (28 jours ou plus) |
| 7 à 13 jours | 30 % | 30 % (14 à 27 jours) |
| 2 à 6 jours | 70 % | 70 % (4 à 13 jours) |
| 0 à 1 jour ou arrivée dépassée | 100 % | 100 % (0 à 3 jours) |

## Réponses aux questions

1. Condition de chevauchement : deux périodes [arrivee, depart) et [debut, fin) se chevauchent si `arrivee < fin` ET `debut < depart`. Avec `<` (strict) on accepte un départ le même jour qu'une arrivée, car le jour de départ n'est pas une nuit.
2. (Midera) La disponibilité doit accepter une arrivée le jour d'un départ parce que le jour de départ n'est pas une nuit occupée : le client libère le bungalow le matin. Exemple réel : un client quitte le Ylang le 14 janvier au matin, un autre client peut arriver le 14 janvier l'après-midi pour la nuit suivante. C'est pour cela qu'on utilise < et pas <=.
3. "Non cumulable" (R10) veut dire que les deux remises peuvent être calculées, mais on n'en applique qu'une seule (la plus forte ; en cas d'égalité on garde la longue durée). "Non applicable" (R9) veut dire que la remise fidélité n'existe pas du tout quand au moins une nuit est en haute saison. Dans C la fidélité existe mais perd face aux 10 % ; dans E la fidélité est non applicable à cause de la haute saison.
4. (Midera) Dans l'exemple F, la taxe est 28 000 Ar car la taxe de séjour (R11) est de 2 000 Ar par adulte et par nuit, comptée seulement sur les 7 premières nuits. Les enfants ne paient pas la taxe. F concerne 2 adultes pour 14 nuits : 2 000 x 2 x 7 = 28 000 Ar (et non 2 000 x 2 x 14).
5. La règle R14 regarde uniquement la nuit d'arrivée. Le 14/07/2027 est en saison moyenne (hors haute saison) donc les seuils normaux s'appliquent : 13 jours avant => 7 à 13 jours = 30 %. Le 15/07/2027 est en haute saison, donc les seuils sont doublés : 13 jours avant tombe dans 4 à 13 jours = 70 %.
6. (Midera) Supprimer la ligne avec DELETE serait une erreur car on perdrait l'historique de la réservation. Par exemple on perdrait : (1) les informations de paiement (net, taxe, acompte versé, pénalité/remboursement) utiles pour la comptabilité, et (2) la trace de l'annulation (dates, client, bungalow, motif/statut) qui sert à prouver ce qui s'est passé en cas de litige.
7. Sans verrou, deux clients peuvent lire "pas de conflit" en même temps puis insérer tous les deux (lecture A, lecture B, insert A, insert B) => double réservation. Avec BEGIN IMMEDIATE, le premier prend le verrou d'écriture tout de suite ; le second attend, puis quand il relit après le COMMIT du premier il voit le conflit et fait ROLLBACK.

## Bogue le plus instructif

Symptôme : une date comme 2027-2-5 ou 2027-02-30 pouvait passer si on ne contrôlait pas strictement.
Cause : une comparaison de chaînes ou un parse trop permissif accepte des formats non normalisés.
Correction : utiliser DateTimeImmutable::createFromFormat('!Y-m-d', $texte) et vérifier que le format renvoyé est identique au texte.
Vérification : test php -r sur Validation::verifierDates('2027-02-30','2027-03-04','2026-12-18') => refus.
Résultat : seules les vraies dates au format AAAA-MM-JJ sont acceptées.

## Chevauchement de périodes (R2) - explication (Midera)

On considère deux périodes : la période demandée [arrivee, depart) et une période existante [debut, fin).
Le départ est exclu (c'est le jour où le client part, la nuit n'est pas occupée).

Il y a conflit quand les deux périodes se croisent :
- conflit si `arrivee < fin` ET `debut < depart`

Les 4 cas de chevauchement (conflit) :

| Cas | Situation | arrivee < fin ? | debut < depart ? | Conflit |
|---|---|---|---|---|
| 1 | La demande commence avant et finit pendant l'existant | oui | oui | oui |
| 2 | La demande commence pendant et finit après l'existant | oui | oui | oui |
| 3 | La demande englobe entièrement l'existant | oui | oui | oui |
| 4 | La demande est à l'intérieur de l'existant | oui | oui | oui |

Cas limite important (pas de conflit) :
- Si le départ existant est égal à l'arrivée demandée (`fin == arrivee`), alors `arrivee < fin` est faux => pas de conflit.
  C'est normal : le client part le matin, l'autre peut arriver le même jour.

Conclusion : on utilise bien `<` (strict) et pas `<=`.
