# Journal de bord individuel

**Nom et prénom :** RANDRIALALATIANA Andhy Stephano
**Numéro étudiant :** ETU004276
**Binôme avec :** RABEMANANJATO Midera Nieferana (ETU004281)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 10h00 | 0 | Création de mes journaux | `bc3fe15` | Fichiers journal-ETU004276.md et journal-ia-ETU004276.md présents dans journal/ | Modèles copiés, structure conservée |
| 2 | 18/12 11h00 | 1 | Contrôles de validation R1 R3 R4 | `9cb86d5` | php -l + tests php -r (date invalide, passé, capacité 2+5, durée 31 nuits, 0 adulte) | Création de src/Validation.php |
| 3 | 18/12 13h10 | 2 | Calcul de la saison (R5) | `660b716` | php -l + test php -r (basse/moyenne/haute) | src/Saison.php |
| 4 | 18/12 13h30 | 2 | Prix d'une nuit et séjour minimal (R6, R7) | `1185bea` | php -l + test php -r (180000/216000/324000, min 5/3/1) | src/Tarif.php |
| 5 | 18/12 14h00 | 2 | Complétion de POST /devis (devis) | `50b6f89` | php -l index.php ; calcul manuel sous-total 1332000 (7 nuits 08-15/02) | Intègre Remise/Facture de Midera |
| 6 | 18/12 14h50 | 2 | Calcul pénalité annulation (R13/R14) | `7d6b041` | php -r : Rakoto 14j/7j/5j => 0 / 136800 / 319200 | src/Annulation.php |
| 7 | 18/12 15h30 | 0 | Mise à jour du journal IA (DeepSeek/Claude) | `b5da3fd` | Relecture du fichier + structure conservée | PR #17 mergée |
| 8 | 18/12 15h45 | 3 | Route POST /annuler/@id (R13/R14) | `0b3d70d` | php -l index.php | Contrôles inconnue/déjà annulée/séjour terminé |
| 9 | 18/12 16h00 | 3 | Complétion NOTES/journaux (relectures, tags) | (ce commit) | Relecture NOTES + journaux + routes présentes | Finalisation des fichiers .md |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `96f475d` | Disponibilite.php : la requête SQL couvre bien CONFIRMEE + fermetures avec `<` strict ; cas arrivée=depart OK. | RAS |
| 2 | `9707fea` | Remise/Facture : remise fidélité bien non applicable en haute saison (R9) et taxe limitée aux 7 premières nuits (R11). | RAS |
| 3 | `b183325` | POST /reserver + Reservation::enregistrer : BEGIN IMMEDIATE/COMMIT/ROLLBACK présents, vérif dispo dans la transaction (R15). | RAS |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `9cb86d5` |
| 2 | `niveau-2` | `50b6f89` |
| 3 | `niveau-3` | `0b3d70d` |
