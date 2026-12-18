# Notes du binÃ´me

**BinÃ´me :** Andhy Stephano RANDRIALALATIANA (A) et Midera Nieferana RABEMANANJATO (B)
**Groupe / classe :** P18B

## RÃ©partition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates, capacitÃ©, durÃ©e et adulte (R1, R3, R4), route POST /devis, jeux d'essai 1 Ã  8 | Disponibilite (R2) avec requete SQL unique (conflits CONFIRMEE + fermetures), parametre pour ignorer une reservation, explication du chevauchement, jeux d'essai 9 a 15, Q2 |
| 2 | Saisons, prix d'une nuit, sÃ©jour minimal (R5 Ã  R7), complÃ©tion de POST /devis et affichage du devis, jeux d'essai de prix | Remises (R8 a R10), taxe de sejour et acompte (R11, R12), jeux d'essai B a G, Q4 |
| 3 | Annulation (R13, R14), route POST /annuler/@id, jeux d'essai d'annulation, table de dÃ©cision | Reservation transactionnelle (R15, BEGIN IMMEDIATE), route POST /reserver, concurrence.php, jeux d'essai reservation/concurrence, Q6 |

## Architecture choisie

Classes crÃ©Ã©es dans `src/` et rÃ´le de chacune (une ligne par classe).

- `Dates.php` : outils de dates fournis (lecture stricte AAAA-MM-JJ, Ã©cart en jours, liste des nuits).
- `Base.php` : connexion SQLite fournie.
- `Validation.php` : contrÃ´les de la demande (R1, R3, R4) : dates valides, capacitÃ©, durÃ©e, au moins un adulte.
- `Disponibilite.php` : vÃ©rification des conflits de pÃ©riode (R2) par requÃªte SQL paramÃ©trÃ©e.
- `Saison.php` : calcul du coefficient de saison d'une nuit (R5).
- `Tarif.php` : prix d'une nuit, sous-total, sÃ©jour minimal, taxe et acompte (R6, R7, R11, R12).
- `Remise.php` : calcul des remises et choix de la plus forte (R8 Ã  R10).
- `Facture.php` : calcul de la taxe de sÃ©jour et de l'acompte (R11, R12).
- `Reservation.php` : enregistrement sÃ»r d'une rÃ©servation en transaction (R15).
- `Annulation.php` : calcul de la pÃ©nalitÃ©, du remboursement et du reste dÃ» (R13, R14).

## Cas limites repÃ©rÃ©s (au moins 5)

| NÂ° | Exigence | Cas limite | DÃ©cision prise | Comment vÃ©rifiÃ© |
|---|---|---|---|---|
<<<<<<< HEAD
| 1 | R2 | Arrivee le jour d'un depart (fin == arrivee) | Pas de conflit (on accepte), car le jour de depart n'est pas une nuit occupee | Test PHP + cas 12 (Ylang 16->18 janvier 2027 accepte) |
| 2 | R9 | Email client avec espaces/majuscules differentes | Normaliser avec TRIM + LOWER pour reconnaitre le meme client | Test PHP seed: '  FALY@EXEMPLE.MG  ' => 5 sejours |
| 3 | R15 | Deux reservations identiques en meme temps sur le meme bungalow | Transaction BEGIN IMMEDIATE + verification dispo dans la transaction => 2e refusee, ROLLBACK | Test PHP memoire + concurrence.php (cas b) |
=======
| 1 | R1 | Date invalide `2027-02-30` | Refus immÃ©diat, seul message de date invalide affichÃ© | Test php -r sur Validation::verifierDates + essai curl (champ date) |
| 2 | R3 | 2 adultes + 5 enfants dans Vanille (4 places) | Refus capacitÃ© (2 + arrondi sup de 5/2 = 5 places) | Test php -r verifierCapacite(2,5,4) => refus |
| 3 | R4 | DÃ©part = arrivÃ©e (0 nuit) | Refus car le dÃ©part doit Ãªtre strictement aprÃ¨s l'arrivÃ©e | Test php -r verifierDates + verifierDureeEtAdultes |
| 4 | R7 | 24 -> 27 dÃ©cembre 2027 (3 nuits) avec nuit en pÃ©riode NoÃ«l | Refus : minimum 5 nuits car une nuit tombe entre 24/12 et 01/01 | Test php -r sejourMinimal(['2027-12-24','2027-12-25','2027-12-26']) = 5 |
| 5 | R6/R10 | Prix week-end et remise avec arrondi (0,5 vers le haut) | Aucun float : calcul en entiers avec intdiv(... + moitiÃ©, diviseur) | Tests php -r prixNuit (216000/324000) et remise 10% de 1332000 = 133200 |
>>>>>>> 4fca6c2 (Mise à jour de mes notes et du journal IA)

## Table de dÃ©cision de l'annulation

| Jours avant l'arrivÃ©e | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % (28 jours ou plus) |
| 7 Ã  13 jours | 30 % | 30 % (14 Ã  27 jours) |
| 2 Ã  6 jours | 70 % | 70 % (4 Ã  13 jours) |
| 0 Ã  1 jour ou arrivÃ©e dÃ©passÃ©e | 100 % | 100 % (0 Ã  3 jours) |

## RÃ©ponses aux questions

1. Condition de chevauchement : deux pÃ©riodes [arrivee, depart) et [debut, fin) se chevauchent si `arrivee < fin` ET `debut < depart`. Avec `<` (strict) on accepte un dÃ©part le mÃªme jour qu'une arrivÃ©e, car le jour de dÃ©part n'est pas une nuit.
2. (Midera) La disponibilitÃ© doit accepter une arrivÃ©e le jour d'un dÃ©part parce que le jour de dÃ©part n'est pas une nuit occupÃ©e : le client libÃ¨re le bungalow le matin. Exemple rÃ©el : un client quitte le Ylang le 14 janvier au matin, un autre client peut arriver le 14 janvier l'aprÃ¨s-midi pour la nuit suivante. C'est pour cela qu'on utilise < et pas <=.
3. "Non cumulable" (R10) veut dire que les deux remises peuvent Ãªtre calculÃ©es, mais on n'en applique qu'une seule (la plus forte ; en cas d'Ã©galitÃ© on garde la longue durÃ©e). "Non applicable" (R9) veut dire que la remise fidÃ©litÃ© n'existe pas du tout quand au moins une nuit est en haute saison. Dans C la fidÃ©litÃ© existe mais perd face aux 10 % ; dans E la fidÃ©litÃ© est non applicable Ã  cause de la haute saison.
4. (Midera) Dans l'exemple F, la taxe est 28 000 Ar car la taxe de sÃ©jour (R11) est de 2 000 Ar par adulte et par nuit, comptÃ©e seulement sur les 7 premiÃ¨res nuits. Les enfants ne paient pas la taxe. F concerne 2 adultes pour 14 nuits : 2 000 x 2 x 7 = 28 000 Ar (et non 2 000 x 2 x 14).
5. La rÃ¨gle R14 regarde uniquement la nuit d'arrivÃ©e. Le 14/07/2027 est en saison moyenne (hors haute saison) donc les seuils normaux s'appliquent : 13 jours avant => 7 Ã  13 jours = 30 %. Le 15/07/2027 est en haute saison, donc les seuils sont doublÃ©s : 13 jours avant tombe dans 4 Ã  13 jours = 70 %.
6. (Midera)
7. Sans verrou, deux clients peuvent lire "pas de conflit" en mÃªme temps puis insÃ©rer tous les deux (lecture A, lecture B, insert A, insert B) => double rÃ©servation. Avec BEGIN IMMEDIATE, le premier prend le verrou d'Ã©criture tout de suite ; le second attend, puis quand il relit aprÃ¨s le COMMIT du premier il voit le conflit et fait ROLLBACK.

6. (Midera) Supprimer la ligne avec DELETE serait une erreur car on perdrait l'historique de la réservation. Par exemple on perdrait : (1) les informations de paiement (net, taxe, acompte versé, pénalité/remboursement) utiles pour la comptabilité, et (2) la trace de l'annulation (dates, client, bungalow, motif/statut) qui sert à prouver ce qui s'est passé en cas de litige.

## Bogue le plus instructif

<<<<<<< HEAD
Bogue (Midera) - concurrence.php :
- Symptome : erreur "table bungalow already exists" lors du cas (b) du script.
- Cause : les connexions SQLite du cas (a) etaient encore ouvertes, donc le fichier .sqlite restait verrouille sous Windows et la recreation de base echouait.
- Correction : fermer les connexions (unset) et utiliser un fichier de test separe pour le cas (b) avant de recreer la base.
Cinq lignes : le sympt├┤me, la cause, la correction.
=======
SymptÃ´me : une date comme 2027-2-5 ou 2027-02-30 pouvait passer si on ne contrÃ´lait pas strictement.
Cause : une comparaison de chaÃ®nes ou un parse trop permissif accepte des formats non normalisÃ©s.
Correction : utiliser DateTimeImmutable::createFromFormat('!Y-m-d', $texte) et vÃ©rifier que le format renvoyÃ© est identique au texte.
VÃ©rification : test php -r sur Validation::verifierDates('2027-02-30','2027-03-04','2026-12-18') => refus.
RÃ©sultat : seules les vraies dates au format AAAA-MM-JJ sont acceptÃ©es.
>>>>>>> 4fca6c2 (Mise à jour de mes notes et du journal IA)

## Chevauchement de pÃ©riodes (R2) - explication (Midera)

On considÃ¨re deux pÃ©riodes : la pÃ©riode demandÃ©e [arrivee, depart) et une pÃ©riode existante [debut, fin).
Le dÃ©part est exclu (c'est le jour oÃ¹ le client part, la nuit n'est pas occupÃ©e).

Il y a conflit quand les deux pÃ©riodes se croisent :
- conflit si `arrivee < fin` ET `debut < depart`

Les 4 cas de chevauchement (conflit) :

| Cas | Situation | arrivee < fin ? | debut < depart ? | Conflit |
|---|---|---|---|---|
| 1 | La demande commence avant et finit pendant l'existant | oui | oui | oui |
| 2 | La demande commence pendant et finit aprÃ¨s l'existant | oui | oui | oui |
| 3 | La demande englobe entiÃ¨rement l'existant | oui | oui | oui |
| 4 | La demande est Ã  l'intÃ©rieur de l'existant | oui | oui | oui |

Cas limite important (pas de conflit) :
- Si le dÃ©part existant est Ã©gal Ã  l'arrivÃ©e demandÃ©e (`fin == arrivee`), alors `arrivee < fin` est faux => pas de conflit.
  C'est normal : le client part le matin, l'autre peut arriver le mÃªme jour.

Conclusion : on utilise bien `<` (strict) et pas `<=`.
