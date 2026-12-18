# Notes du binôme

**Binôme :** Andhy Stephano RANDRIALALATIANA (A) et Midera Nieferana RABEMANANJATO (B)
**Groupe / classe :** P18B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. (Midera) La disponibilité doit accepter une arrivée le jour d'un départ parce que le jour de départ n'est pas une nuit occupée : le client libère le bungalow le matin. Exemple réel : un client quitte le Ylang le 14 janvier au matin, un autre client peut arriver le 14 janvier l'après-midi pour la nuit suivante. C'est pour cela qu'on utilise < et pas <=.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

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
