# Journal d'usage de l'IA individuel

**Nom et prénom :** RABEMANANJATO Midera Nieferana
**Numéro étudiant :** ETU004281
**Binôme avec :** RANDRIALALATIANA Andhy Stephano (ETU004276)

## Règle

L'usage d'un assistant IA est autorisé, à condition de le déclarer dans ce journal. Je reste responsable du code livré : je dois pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions (une ligne par échange important).

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 |  | Deepseek | M'aider à organiser mes étapes (Midera, personne B) et à préparer mes journaux .md sans toucher aux tâches d'Andhy | Modifiée | J'ai vérifié que mon nom/numéro sont corrects et j'ajuste le texte avec mes propres mots avant le commit | Vérification manuelle des consignes du TP et du contenu des fichiers | `ab017c9` |
| 2 | (à compléter) |Deepseek | Préparer la classe Disponibilite (R2) avec une seule requête SQL et un paramètre pour ignorer une réservation | Modifiée | J'ai relu la condition de chevauchement (`<` et pas `<=`) et vérifié que les fermetures sont aussi comptées | Vérification par lecture du code + test PHP rapide sur les données seed |  |  |
| 3 | (a completer) |Deepseek   | M'aider a verifier les cas 9-15 (disponibilite/fermeture) et a rediger la reponse Q2 | Modifiee | J'ai reformule Q2 avec mes mots et verifie la condition de chevauchement | Test PHP sur les donnees seed (cas 9-15 + option ignorer reservation) |  |
| 4 | (a completer) | Deepseek | Coder la remise de longue duree R8 (Midera) dans une classe Remise | Modifiee | J'ai verifie les seuils (7 nuits=10%, 14 nuits=15%) avec les exemples du TP | Verification par lecture + test mental (6/7/14 nuits) |  |
| 5 | (a completer) | Deepseek | Coder la remise de fidelite R9 (Midera) : comptage sejours termines + pourcentage | Modifiee | J'ai verifie le critere depart <= jour, CONFIRMEE seulement, email normalise (TRIM/LOWER) et HS non applicable | Test PHP seed: Faly 5 sejours 8%, Rakoto 2 sejours 5%, email avec espaces/majuscules OK |  |
| 6 | 13h5 | Deepseek | Coder le choix de remise R10 (non-cumul, egalite => longue duree, arrondi entier) | Modifiee | J'ai verifie la regle d'egalite et l'arrondi avec intdiv(...+50,100) | Test PHP sur cas C/D/D2/E/F du TP |  |
| 7 | 14h | Deepseek | Coder la taxe de sejour R11 et l'acompte R12 dans une classe Facture | Modifiee | J'ai verifie les regles: taxe sur 7 premieres nuits/adulte seulement, acompte 30% arrondi au millier superieur, net entier si arrivee < 7 jours | Test PHP sur exemples A,B,D,F,G,H du TP |  |
| 8 | 14h15 | Deepseek | Rediger Q4 et verifier les cas B-G cote Midera (remises/taxe/acompte) | Modifiee | J'ai reformule Q4 avec mes mots et verifie les calculs sur les exemples du TP | Script PHP (B-G) : resultats conformes aux valeurs attendues |  |
| 9 | 14h23 | Deepseek | Coder R15 (reservation transactionnelle BEGIN IMMEDIATE, COMMIT/ROLLBACK) | Modifiee | J'ai verifie que la dispo est controlee dans la transaction et que le ROLLBACK se fait en cas d'erreur | Test PHP memoire: 1ere insertion OK, 2e refusee, 1 seule ligne en base |  |
| 10 | (a completer) | Deepseek | Ajouter la route POST /reserver (Midera) en reutilisant les controles et Reservation::enregistrer | Modifiee | J'ai garde la logique de recalcul (controles + devis) puis enregistrement du net/taxe/acompte verse; pas touche a /devis d'Andhy | Verification syntaxe php -l |  |
| 11 | (a completer) | Deepseek | Ecrire concurrence.php pour montrer double reservation sans verrou et refus avec BEGIN IMMEDIATE | Modifiee | J'ai corrige le script (fermeture connexions/fichiers) et verifie le resultat attendu | Execution php concurrence.php (cas a=2 lignes, cas b=1 ligne + busy) |  |
| 12 | (a completer) | deepseek | Rediger Q6 et verifier les tests reservation/fidelite (double reservation, annule/futur ignore) | Modifiee | J'ai formule Q6 avec 2 informations perdues concretes (paiement/compta et trace annulation) | Test PHP: 2e reservation refusee, annule/futur non comptes |  |

## Bilan personnel (trois a cinq lignes)

1. Un cas ou l'IA s'est trompee, et comment je l'ai repere : elle a propose une commande PowerShell/Python qui a casse les variables PHP (, ) dans concurrence.php. Je l'ai vu grace a l'erreur de syntaxe PHP, puis j'ai reecrit le script correctement.
2. Une chose comprise grace a elle : le role de BEGIN IMMEDIATE pour bloquer les autres ecritures pendant la verification de disponibilite et eviter la double reservation.
3. Une regle (R1 a R15) que je sais maintenant expliquer sans elle : R2, car on detecte un chevauchement avec arrivee < fin et debut < depart, donc un depart le meme jour qu'une arrivee ne bloque pas.

## Declaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influence mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livre.
