# Journal d'usage de l'IA individuel

**Nom et prénom :**  RANDRIALALATIANA Andhy Stephano
**Numéro étudiant :** ETU004276
**Binôme avec :** RABEMANANJATO Midera Nieferana (ETU004281)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 13h10 | OpenCode, iceman-free | Vérifier la règle R1 (dates strictes) et la structure de Validation | Gardée en partie | J'ai gardé la lecture stricte avec `Dates::lire` et ajouté les messages de refus | Tests php -r : date 2027-02-30 refusée, arrivée passée refusée | `9cb86d5` |
| 2 | 14h00 | OpenCode, iceman-free | Confirmer le calcul du coefficient saison (R5) et prix nuit (R6) sans float | Modifiée | Calcul en entiers avec `intdiv(... + moitié, diviseur)` au lieu d'arrondis flottants | php -r : 180000/216000/324000 obtenus | `1185bea` |
| 3 | 15h30 | OpenCode, iceman-free | Aide pour structurer la table de décision annulation (R13/R14) | Gardée | Seuils doublés appliqués seulement si la nuit d'arrivée est en haute saison | Vérification manuelle des exemples Rakoto/haute saison du sujet | (à compléter) |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : une suggestion utilisait des calculs en float pour les pourcentages ; je l'ai repéré en relisant la consigne "Aucun float" et je suis passé à `intdiv`.
2. Une chose comprise grâce à elle : la condition de chevauchement `[arrivee, depart)` se teste avec `arrivee < fin` et `debut < depart`, ce qui autorise arrivée = départ précédent.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R1, car je sais vérifier une vraie date AAAA-MM-JJ et refuser une arrivée dans le passé ou un départ non strictement après l'arrivée.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
