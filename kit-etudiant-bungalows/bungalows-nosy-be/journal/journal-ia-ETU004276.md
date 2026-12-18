# Journal d'usage de l'IA individuel

**Nom et prénom :**  RANDRIALALATIANA Andhy Stephano
**Numéro étudiant :** ETU004276
**Binôme avec :** RABEMANANJATO Midera Nieferana (ETU004281)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h10 | DeepSeek | J'ai demandé comment vérifier une vraie date AAAA-MM-JJ en PHP (refuser 2027-02-30) | Gardée en partie | J'ai pris l'idée puis j'ai fait des copier-coller de petits tests php -r pour voir les refus | php -r : date invalide refusée, arrivée passée refusée | `9cb86d5` |
| 2 | 11h45 | Claude | J'ai demandé comment gérer la capacité avec enfants/2 arrondi au supérieur (R3) | Gardée en partie | L'IA m'a montré intdiv, j'ai réécrit la formule et les messages à ma façon | php -r : 2 adultes + 5 enfants sur 4 places => refus ; 2+4 => accepté | `9cb86d5` |
| 3 | 13h20 | Claude | J'ai demandé comment calculer la saison et le prix d'une nuit sans float | Modifiée | J'ai gardé le principe, puis j'ai utilisé intdiv avec arrondi entier (pas de virgule) | php -r : 180000 / 216000 / 324000 et séjour min 5/3/1 | `1185bea` |
| 4 | 14h05 | DeepSeek | J'ai demandé comment compléter la route POST /devis et brancher Remise/Facture | Gardée en partie | J'ai copié une base de structure puis j'ai adapté les noms de variables et les contrôles moi-même | php -l sur index.php + calcul manuel sous-total 1332000 (7 nuits 08-15/02) | `50b6f89` |
| 5 | 15h10 | DeepSeek | J'ai demandé comment organiser le calcul de pénalité d'annulation (R13/R14) | Gardée en partie | J'ai repris la logique des paliers puis j'ai codé moi-même la méthode et les tests | php -r : Rakoto 14j/7j/5j => 0 / 136800 / 319200 | `7d6b041` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle m'a proposé un calcul avec des nombres à virgule, je l'ai vu en relisant la règle "aucun float" et j'ai corrigé avec intdiv.
2. Une chose comprise grâce à elle : j'ai mieux compris le test strict des dates AAAA-MM-JJ (comparer le format renvoyé au texte saisi) et la condition de chevauchement avec `<`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R1, je sais expliquer comment refuser une date invalide, une arrivée dans le passé ou un départ non strictement après l'arrivée.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
