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
- `Annulation.php` : calcul de la pénalité, du remboursement et du reste dû (R13, R14).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivee le jour d'un depart (fin == arrivee) | Pas de conflit (on accepte), car le jour de depart n'est pas une nuit occupee | Test PHP + cas 12 (Ylang 16->18 janvier 2027 accepte) |
| 2 | R9 | Email client avec espaces/majuscules differentes | Normaliser avec TRIM + LOWER pour reconnaitre le meme client | Test PHP seed: '  FALY@EXEMPLE.MG  ' => 5 sejours |
| 3 | R15 | Deux reservations identiques en meme temps sur le meme bungalow | Transaction BEGIN IMMEDIATE + verification dispo dans la transaction => 2e refusee, ROLLBACK | Test PHP memoire + concurrence.php (cas b) |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. (Midera) La disponibilité doit accepter une arrivée le jour d'un départ parce que le jour de départ n'est pas une nuit occupée : le client libère le bungalow le matin. Exemple réel : un client quitte le Ylang le 14 janvier au matin, un autre client peut arriver le 14 janvier l'après-midi pour la nuit suivante. C'est pour cela qu'on utilise < et pas <=.

4. (Midera) Dans l'exemple F, la taxe est 28 000 Ar car la taxe de séjour (R11) est de 2 000 Ar par adulte et par nuit, comptée seulement sur les 7 premières nuits. Les enfants ne paient pas la taxe. F concerne 2 adultes pour 14 nuits : 2 000 x 2 x 7 = 28 000 Ar (et non 2 000 x 2 x 14).

6. (Midera) Supprimer la ligne avec DELETE serait une erreur car on perdrait l'historique de la réservation. Par exemple on perdrait : (1) les informations de paiement (net, taxe, acompte versé, pénalité/remboursement) utiles pour la comptabilité, et (2) la trace de l'annulation (dates, client, bungalow, motif/statut) qui sert à prouver ce qui s'est passé en cas de litige.

## Bogue le plus instructif

Bogue (Midera) - concurrence.php :
- Symptome : erreur "table bungalow already exists" lors du cas (b) du script.
- Cause : les connexions SQLite du cas (a) etaient encore ouvertes, donc le fichier .sqlite restait verrouille sous Windows et la recreation de base echouait.
- Correction : fermer les connexions (unset) et utiliser un fichier de test separe pour le cas (b) avant de recreer la base.
Cinq lignes : le sympt├┤me, la cause, la correction.

## Chevauchement de p├®riodes (R2) - explication (Midera)

On consid├¿re deux p├®riodes : la p├®riode demand├®e [arrivee, depart) et une p├®riode existante [debut, fin).
Le d├®part est exclu (c'est le jour o├╣ le client part, la nuit n'est pas occup├®e).

Il y a conflit quand les deux p├®riodes se croisent :
- conflit si `arrivee < fin` ET `debut < depart`

Les 4 cas de chevauchement (conflit) :

| Cas | Situation | arrivee < fin ? | debut < depart ? | Conflit |
|---|---|---|---|---|
| 1 | La demande commence avant et finit pendant l'existant | oui | oui | oui |
| 2 | La demande commence pendant et finit apr├¿s l'existant | oui | oui | oui |
| 3 | La demande englobe enti├¿rement l'existant | oui | oui | oui |
| 4 | La demande est ├á l'int├®rieur de l'existant | oui | oui | oui |

Cas limite important (pas de conflit) :
- Si le d├®part existant est ├®gal ├á l'arriv├®e demand├®e (`fin == arrivee`), alors `arrivee < fin` est faux => pas de conflit.
  C'est normal : le client part le matin, l'autre peut arriver le m├¬me jour.

Conclusion : on utilise bien `<` (strict) et pas `<=`.