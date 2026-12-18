# Journal de bord individuel

**Nom et prénom :** RABEMANANJATO Midera Nieferana
**Numéro étudiant :** ETU004281
**Binôme avec :** RANDRIALALATIANA Andhy Stephano (ETU004276)

## Mode d'emploi

1. Une ligne par commit important (au moins un par tâche, et un par relecture croisée).
2. Le hash s'obtient avec `git log --oneline -1` (7 premiers caractères). Comme le hash n'existe qu'après le commit, je l'ajoute dans le journal puis je le valide au commit suivant.
3. Je pousse le journal avec le reste (`git push`).

Messages de commit : phrase courte en français, à l'infinitif ou au nom.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 (à compléter) | 0 | Création de mes journaux (journal de bord + journal IA) | `ab017c9` | - | J'ai préparé mes fichiers de suivi personnel pour le TP |
| 2 | 18/12 (à compléter) | 0 | Ajout de l'explication du chevauchement dans NOTES.md + mise à jour hash journal |  | - | J'ai expliqué la règle de chevauchement (R2) avec le cas départ=arrivée |
| 3 | 18/12 (à compléter) | 1 | Ajout de la requête de disponibilité (R2) + paramètre pour ignorer une réservation |  | Test manuel PHP (conflit réservation / pas de conflit / fermeture / ignore réservation) | Une seule requête SQL avec paramètres liés, compte CONFIRMEE + fermetures |
| 4 | 18/12 (a completer) | 1 | Reponse Q2 dans NOTES + verification des jeux d'essai 9 a 15 (disponibilite/fermeture) |  | Cas 9-15 verifies en PHP (refus/acceptes attendus) + option ignorer reservation testee | Verification faite avec script PHP sur les donnees seed |
| 5 | 18/12 (a completer) | 2 | Ajout de la remise de longue duree (R8) |  | 7 nuits => 10%, 14 nuits => 15%, 6 nuits => 0% | Verification rapide par calcul mental + lecture du code |
| 6 | 18/12 (a completer) | 2 | Ajout de la remise de fidelite (R9) |  | Faly=5 sejours=>8%, Rakoto=2=>5%, inconnu=0, email avec espaces/majuscules OK | Test PHP sur base seed (jour 2026-12-18) |
| 7 | 18/12 (a completer) | 2 | Ajout du non-cumul des remises (R10) |  | Cas C (longue duree gagne), D/D2 (fidelite), E (aucune), F (15%) | Test PHP sur exemples du TP |
| 8 | 18/12 (a completer) | 2 | Ajout de la taxe de sejour et de l'acompte (R11, R12) |  | Exemples A,B,D,F,G,H (taxe + acompte) conformes au TP | Test PHP sur exemples du TP |
| 9 | 18/12 (a completer) | 2 | Reponse Q4 + verification des jeux d'essai B-G (partie Midera: remises/taxe/acompte) |  | B,C,D,D2,E,F,G conformes cote remises/taxe/acompte | Script PHP de verification (seed) |
| 10 | 18/12 (a completer) | 3 | Ajout de la reservation transactionnelle (R15) |  | Insertion OK puis double reservation refusee (transaction) | Test PHP en memoire (BEGIN IMMEDIATE + ROLLBACK) |
| 11 | 18/12 (a completer) | 3 | Ajout de la route POST /reserver (recalcul + enregistrement) |  | Verification syntaxe PHP + appel de Reservation::enregistrer | php -l sur index.php et Reservation.php |
| 12 | 18/12 (a completer) | 3 | Ajout du script concurrence.php (preuve R15) |  | (a) 2 reservations inserees sans verrou, (b) 2e refusée avec BEGIN IMMEDIATE | Execution php concurrence.php |
| 13 | 18/12 (a completer) | 3 | Reponse Q6 + verification tests reservation/fidelite (Midera) |  | Double reservation refusee; sejour annule/futur ignore dans compteur fidelite | Test PHP (Reservation + Remise) |
| 14 | 18/12 (a completer) | Final | Completion NOTES (3 cas limites + bug instructif) + bilan/declaration journal IA |  | Verification manuelle du contenu Midera | Relecture NOTES.md et journal-ia-ETU004281.md |

## Relectures croisées

À la fin de chaque niveau, je relis le code d'Andhy et je note une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |  |  |  |
| 2 |  |  |  |
| 3 |  |  |  |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |  |
| 2 | `niveau-2` |  |
| 3 | `niveau-3` |  |
