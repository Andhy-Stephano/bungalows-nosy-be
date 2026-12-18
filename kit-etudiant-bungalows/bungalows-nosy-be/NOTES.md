# Notes du binÃƒÂ´me

**BinÃƒÂ´me :** Andhy Stephano RANDRIALALATIANA (A) et Midera Nieferana RABEMANANJATO (B)
**Groupe / classe :** P18B

## RÃƒÂ©partition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates, capacitÃƒÂ©, durÃƒÂ©e et adulte (R1, R3, R4), route POST /devis, jeux d'essai 1 ÃƒÂ  8 | Disponibilite (R2) avec requete SQL unique (conflits CONFIRMEE + fermetures), parametre pour ignorer une reservation, explication du chevauchement, jeux d'essai 9 a 15, Q2 |
| 2 | Saisons, prix d'une nuit, sÃƒÂ©jour minimal (R5 ÃƒÂ  R7), complÃƒÂ©tion de POST /devis et affichage du devis, jeux d'essai de prix | Remises (R8 a R10), taxe de sejour et acompte (R11, R12), jeux d'essai B a G, Q4 |
| 3 | Annulation (R13, R14), route POST /annuler/@id, jeux d'essai d'annulation, table de dÃƒÂ©cision | Reservation transactionnelle (R15, BEGIN IMMEDIATE), route POST /reserver, concurrence.php, jeux d'essai reservation/concurrence, Q6 |

## Architecture choisie

Classes crÃƒÂ©ÃƒÂ©es dans `src/` et rÃƒÂ´le de chacune (une ligne par classe).

- `Dates.php` : outils de dates fournis (lecture stricte AAAA-MM-JJ, ÃƒÂ©cart en jours, liste des nuits).
- `Base.php` : connexion SQLite fournie.
- `Validation.php` : contrÃƒÂ´les de la demande (R1, R3, R4) : dates valides, capacitÃƒÂ©, durÃƒÂ©e, au moins un adulte.
- `Disponibilite.php` : vÃƒÂ©rification des conflits de pÃƒÂ©riode (R2) par requÃƒÂªte SQL paramÃƒÂ©trÃƒÂ©e.
- `Saison.php` : calcul du coefficient de saison d'une nuit (R5).
- `Tarif.php` : prix d'une nuit, sous-total, sÃƒÂ©jour minimal, taxe et acompte (R6, R7, R11, R12).
- `Remise.php` : calcul des remises et choix de la plus forte (R8 ÃƒÂ  R10).
- `Facture.php` : calcul de la taxe de sÃƒÂ©jour et de l'acompte (R11, R12).
- `Reservation.php` : enregistrement sÃƒÂ»r d'une rÃƒÂ©servation en transaction (R15).
- `Annulation.php` : calcul de la pÃƒÂ©nalitÃƒÂ©, du remboursement et du reste dÃƒÂ» (R13, R14).

## Cas limites repÃƒÂ©rÃƒÂ©s (au moins 5)

| NÃ‚Â° | Exigence | Cas limite | DÃƒÂ©cision prise | Comment vÃƒÂ©rifiÃƒÂ© |
|---|---|---|---|---|
| 1 | R1 | Date invalide `2027-02-30` | Refus immÃƒÂ©diat, seul message de date invalide affichÃƒÂ© | Test php -r sur Validation::verifierDates + essai curl (champ date) |
| 2 | R3 | 2 adultes + 5 enfants dans Vanille (4 places) | Refus capacitÃƒÂ© (2 + arrondi sup de 5/2 = 5 places) | Test php -r verifierCapacite(2,5,4) => refus |
| 3 | R4 | DÃƒÂ©part = arrivÃƒÂ©e (0 nuit) | Refus car le dÃƒÂ©part doit ÃƒÂªtre strictement aprÃƒÂ¨s l'arrivÃƒÂ©e | Test php -r verifierDates + verifierDureeEtAdultes |
| 4 | R7 | 24 -> 27 dÃƒÂ©cembre 2027 (3 nuits) avec nuit en pÃƒÂ©riode NoÃƒÂ«l | Refus : minimum 5 nuits car une nuit tombe entre 24/12 et 01/01 | Test php -r sejourMinimal(['2027-12-24','2027-12-25','2027-12-26']) = 5 |
| 5 | R6/R10 | Prix week-end et remise avec arrondi (0,5 vers le haut) | Aucun float : calcul en entiers avec intdiv(... + moitiÃƒÂ©, diviseur) | Tests php -r prixNuit (216000/324000) et remise 10% de 1332000 = 133200 |

## Table de dÃƒÂ©cision de l'annulation

| Jours avant l'arrivÃƒÂ©e | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % (28 jours ou plus) |
| 7 ÃƒÂ  13 jours | 30 % | 30 % (14 ÃƒÂ  27 jours) |
| 2 ÃƒÂ  6 jours | 70 % | 70 % (4 ÃƒÂ  13 jours) |
| 0 ÃƒÂ  1 jour ou arrivÃƒÂ©e dÃƒÂ©passÃƒÂ©e | 100 % | 100 % (0 ÃƒÂ  3 jours) |

## RÃƒÂ©ponses aux questions

1. Condition de chevauchement : deux pÃƒÂ©riodes [arrivee, depart) et [debut, fin) se chevauchent si `arrivee < fin` ET `debut < depart`. Avec `<` (strict) on accepte un dÃƒÂ©part le mÃƒÂªme jour qu'une arrivÃƒÂ©e, car le jour de dÃƒÂ©part n'est pas une nuit.
2. (Midera) La disponibilitÃƒÂ© doit accepter une arrivÃƒÂ©e le jour d'un dÃƒÂ©part parce que le jour de dÃƒÂ©part n'est pas une nuit occupÃƒÂ©e : le client libÃƒÂ¨re le bungalow le matin. Exemple rÃƒÂ©el : un client quitte le Ylang le 14 janvier au matin, un autre client peut arriver le 14 janvier l'aprÃƒÂ¨s-midi pour la nuit suivante. C'est pour cela qu'on utilise < et pas <=.
3. "Non cumulable" (R10) veut dire que les deux remises peuvent ÃƒÂªtre calculÃƒÂ©es, mais on n'en applique qu'une seule (la plus forte ; en cas d'ÃƒÂ©galitÃƒÂ© on garde la longue durÃƒÂ©e). "Non applicable" (R9) veut dire que la remise fidÃƒÂ©litÃƒÂ© n'existe pas du tout quand au moins une nuit est en haute saison. Dans C la fidÃƒÂ©litÃƒÂ© existe mais perd face aux 10 % ; dans E la fidÃƒÂ©litÃƒÂ© est non applicable ÃƒÂ  cause de la haute saison.
4. (Midera) Dans l'exemple F, la taxe est 28 000 Ar car la taxe de sÃƒÂ©jour (R11) est de 2 000 Ar par adulte et par nuit, comptÃƒÂ©e seulement sur les 7 premiÃƒÂ¨res nuits. Les enfants ne paient pas la taxe. F concerne 2 adultes pour 14 nuits : 2 000 x 2 x 7 = 28 000 Ar (et non 2 000 x 2 x 14).
5. La rÃƒÂ¨gle R14 regarde uniquement la nuit d'arrivÃƒÂ©e. Le 14/07/2027 est en saison moyenne (hors haute saison) donc les seuils normaux s'appliquent : 13 jours avant => 7 ÃƒÂ  13 jours = 30 %. Le 15/07/2027 est en haute saison, donc les seuils sont doublÃƒÂ©s : 13 jours avant tombe dans 4 ÃƒÂ  13 jours = 70 %.
6. (Midera)
7. Sans verrou, deux clients peuvent lire "pas de conflit" en mÃƒÂªme temps puis insÃƒÂ©rer tous les deux (lecture A, lecture B, insert A, insert B) => double rÃƒÂ©servation. Avec BEGIN IMMEDIATE, le premier prend le verrou d'ÃƒÂ©criture tout de suite ; le second attend, puis quand il relit aprÃƒÂ¨s le COMMIT du premier il voit le conflit et fait ROLLBACK.

6. (Midera) Supprimer la ligne avec DELETE serait une erreur car on perdrait l'historique de la rÃ©servation. Par exemple on perdrait : (1) les informations de paiement (net, taxe, acompte versÃ©, pÃ©nalitÃ©/remboursement) utiles pour la comptabilitÃ©, et (2) la trace de l'annulation (dates, client, bungalow, motif/statut) qui sert Ã  prouver ce qui s'est passÃ© en cas de litige.

## Bogue le plus instructif

SymptÃƒÂ´me : une date comme 2027-2-5 ou 2027-02-30 pouvait passer si on ne contrÃƒÂ´lait pas strictement.
Cause : une comparaison de chaÃƒÂ®nes ou un parse trop permissif accepte des formats non normalisÃƒÂ©s.
Correction : utiliser DateTimeImmutable::createFromFormat('!Y-m-d', $texte) et vÃƒÂ©rifier que le format renvoyÃƒÂ© est identique au texte.
VÃƒÂ©rification : test php -r sur Validation::verifierDates('2027-02-30','2027-03-04','2026-12-18') => refus.
RÃƒÂ©sultat : seules les vraies dates au format AAAA-MM-JJ sont acceptÃƒÂ©es.

## Chevauchement de pÃƒÂ©riodes (R2) - explication (Midera)

On considÃƒÂ¨re deux pÃƒÂ©riodes : la pÃƒÂ©riode demandÃƒÂ©e [arrivee, depart) et une pÃƒÂ©riode existante [debut, fin).
Le dÃƒÂ©part est exclu (c'est le jour oÃƒÂ¹ le client part, la nuit n'est pas occupÃƒÂ©e).

Il y a conflit quand les deux pÃƒÂ©riodes se croisent :
- conflit si `arrivee < fin` ET `debut < depart`

Les 4 cas de chevauchement (conflit) :

| Cas | Situation | arrivee < fin ? | debut < depart ? | Conflit |
|---|---|---|---|---|
| 1 | La demande commence avant et finit pendant l'existant | oui | oui | oui |
| 2 | La demande commence pendant et finit aprÃƒÂ¨s l'existant | oui | oui | oui |
| 3 | La demande englobe entiÃƒÂ¨rement l'existant | oui | oui | oui |
| 4 | La demande est ÃƒÂ  l'intÃƒÂ©rieur de l'existant | oui | oui | oui |

Cas limite important (pas de conflit) :
- Si le dÃƒÂ©part existant est ÃƒÂ©gal ÃƒÂ  l'arrivÃƒÂ©e demandÃƒÂ©e (`fin == arrivee`), alors `arrivee < fin` est faux => pas de conflit.
  C'est normal : le client part le matin, l'autre peut arriver le mÃƒÂªme jour.

Conclusion : on utilise bien `<` (strict) et pas `<=`.
