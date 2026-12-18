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
| 6 | 15h40 | Claude | J'ai demandé comment écrire la route POST /annuler/@id avec les refus (inconnue, déjà annulée, séjour terminé) | Gardée en partie | J'ai repris la structure de route puis j'ai ajouté moi-même les contrôles et l'appel à Annulation::calculer | php -l sur public/index.php + relecture des cas R13/R14 | `0b3d70d` |
| 7 | 16h00 | DeepSeek | J'ai demandé de m'aider à relire mes fichiers .md (journal, NOTES) pour vérifier ce qui manquait | Gardée en partie | J'ai fait des copier-coller de bouts de fichiers pour comparer, puis j'ai complété les lignes manquantes moi-même | Relecture manuelle de NOTES.md et des deux journaux | `0154e89` |
| 8 | 16h10 | DeepSeek | J'ai demandé comment présenter la table de décision d'annulation (R13/R14) dans NOTES.md | Gardée en partie | J'ai copié un exemple de tableau puis j'ai rempli moi-même les seuils normaux et doublés en haute saison | Vérification avec les exemples Rakoto (14j/7j/5j) et l'exemple haute saison du sujet | `0154e89` |
| 9 | 16h20 | Claude | J'ai demandé de vérifier pourquoi mon import Annulation manquait dans index.php | Gardée | J'ai ajouté le `use` manquant puis j'ai relancé un php -l pour confirmer | php -l public/index.php => No syntax errors | `8343bee` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle m'a proposé un calcul avec des nombres à virgule, je l'ai vu en relisant la règle "aucun float" et j'ai corrigé avec intdiv.
2. Une chose comprise grâce à elle : j'ai mieux compris le test strict des dates AAAA-MM-JJ (comparer le format renvoyé au texte saisi) et la condition de chevauchement avec `<`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R1, je sais expliquer comment refuser une date invalide, une arrivée dans le passé ou un départ non strictement après l'arrivée. Je sais aussi expliquer R13/R14 : la pénalité dépend des jours avant l'arrivée et les seuils sont doublés si la nuit d'arrivée est en haute saison.
4. Ce que j'ai fait moi-même : j'ai testé avec des commandes php -r/php -l, j'ai adapté les noms de variables, j'ai fait des copier-coller de petits tests puis j'ai corrigé le code, et j'ai relu le code de mon binôme avant de valider.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
