<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Facture;
use Bungalows\Remise;
use Bungalows\Reservation;
use Bungalows\Saison;
use Bungalows\Tarif;
use Bungalows\Validation;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $db = Base::ouvrir();
    $s = demande();
    $jour = jourDuFormulaire();

    $erreursDates = Validation::verifierDates($s['arrivee'], $s['depart'], $jour);
    if ($erreursDates !== []) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreursDates, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $erreurs = array_merge(
        Validation::verifierDureeEtAdultes($s['arrivee'], $s['depart'], $s['adultes']),
        []
    );

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $s['id_bungalow']]);
    $bungalow = $stmt->fetch();
    if ($bungalow === false) {
        $erreurs[] = 'Bungalow introuvable.';
    } else {
        $erreurs = array_merge(
            $erreurs,
            Validation::verifierCapacite($s['adultes'], $s['enfants'], (int) $bungalow['capacite'])
        );
    }

    if ($erreurs !== [] || $bungalow === false) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $nuits = Dates::nuits($s['arrivee'], $s['depart']);
    $erreursNiveau1Et2 = [];

    $min = Tarif::sejourMinimal($nuits);
    if (count($nuits) < $min) {
        $erreursNiveau1Et2[] = 'Séjour trop court : minimum ' . $min . ' nuit(s) pour cette période.';
    }

    if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $s['arrivee'], $s['depart'])) {
        $erreursNiveau1Et2[] = 'Bungalow indisponible sur cette période (réservation confirmée ou fermeture).';
    }

    if ($erreursNiveau1Et2 !== []) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreursNiveau1Et2, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $calcul = Tarif::calculerNuits((int) $bungalow['prix_base'], $nuits);
    $sousTotal = $calcul['sousTotal'];
    $nbNuits = count($nuits);

    $hauteSaison = false;
    foreach ($nuits as $nuit) {
        if (Saison::estHaute($nuit)) {
            $hauteSaison = true;
            break;
        }
    }

    $nbSejours = Remise::nombreSejoursTermines($db, $s['email'], $jour);
    $remiseLongue = Remise::longueDuree($nbNuits);
    $remiseFidelite = Remise::pourcentageFidelite($nbSejours, $hauteSaison);
    $remise = Remise::choisir($sousTotal, $remiseLongue, $remiseFidelite);

    $net = $sousTotal - $remise['montant'];
    $taxe = Facture::taxeSejour($s['adultes'], $nbNuits);
    $total = $net + $taxe;
    $acompte = Facture::acompte($net, $s['arrivee'], $jour);

    $libelleRemise = 'aucune';
    if ($remise['type'] !== 'aucune') {
        $nom = $remise['type'] === 'longue_duree' ? 'longue durée' : 'fidélité';
        $libelleRemise = $nom . ' (' . $remise['pourcentage'] . ' %)';
    }

    $lignes = [
        ['Nombre de nuits', $nbNuits],
        ['Sous-total', $sousTotal],
        ['Remise', $libelleRemise . ($remise['montant'] > 0 ? ' : -' . $remise['montant'] . ' Ar' : '')],
        ['Net (hors taxe)', $net],
        ['Taxe de séjour', $taxe],
        ['Total', $total],
        ['Acompte à verser', $acompte],
    ];

    page([
        'saisie' => $s,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $calcul['detail'],
            'reservable' => false,
        ],
        'message' => ['type' => 'ok', 'texte' => 'Devis calculé.'],
    ]);
});

Flight::route('POST /reserver', function (): void {
    $db = Base::ouvrir();
    $s = demande();
    $jour = jourDuFormulaire();

    $erreursDates = Validation::verifierDates($s['arrivee'], $s['depart'], $jour);
    if ($erreursDates !== []) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreursDates, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $erreurs = Validation::verifierDureeEtAdultes($s['arrivee'], $s['depart'], $s['adultes']);

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $s['id_bungalow']]);
    $bungalow = $stmt->fetch();
    if ($bungalow === false) {
        $erreurs[] = 'Bungalow introuvable.';
    } else {
        $erreurs = array_merge(
            $erreurs,
            Validation::verifierCapacite($s['adultes'], $s['enfants'], (int) $bungalow['capacite'])
        );
    }

    if ($erreurs !== [] || $bungalow === false) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $nuits = Dates::nuits($s['arrivee'], $s['depart']);
    $erreursNiveau1Et2 = [];

    $min = Tarif::sejourMinimal($nuits);
    if (count($nuits) < $min) {
        $erreursNiveau1Et2[] = 'SAcjour trop court : minimum ' . $min . ' nuit(s) pour cette pAcriode.';
    }

    if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $s['arrivee'], $s['depart'])) {
        $erreursNiveau1Et2[] = 'Bungalow indisponible sur cette pAcriode (rAcservation confirmAce ou fermeture).';
    }

    if ($erreursNiveau1Et2 !== []) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreursNiveau1Et2, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $calcul = Tarif::calculerNuits((int) $bungalow['prix_base'], $nuits);
    $sousTotal = $calcul['sousTotal'];
    $nbNuits = count($nuits);

    $hauteSaison = false;
    foreach ($nuits as $nuit) {
        if (Saison::estHaute($nuit)) {
            $hauteSaison = true;
            break;
        }
    }

    $nbSejours = Remise::nombreSejoursTermines($db, $s['email'], $jour);
    $remiseLongue = Remise::longueDuree($nbNuits);
    $remiseFidelite = Remise::pourcentageFidelite($nbSejours, $hauteSaison);
    $remise = Remise::choisir($sousTotal, $remiseLongue, $remiseFidelite);

    $net = $sousTotal - $remise['montant'];
    $taxe = Facture::taxeSejour($s['adultes'], $nbNuits);
    $acompte = Facture::acompte($net, $s['arrivee'], $jour);

    try {
        $id = Reservation::enregistrer($db, [
            'id_bungalow' => (int) $bungalow['id'],
            'nom_client' => $s['nom_client'],
            'email' => $s['email'],
            'arrivee' => $s['arrivee'],
            'depart' => $s['depart'],
            'adultes' => $s['adultes'],
            'enfants' => $s['enfants'],
            'net' => $net,
            'taxe' => $taxe,
            'verse' => $acompte,
            'jour' => $jour,
        ]);
        page([
            'jour' => $jour,
            'message' => ['type' => 'ok', 'texte' => 'RAcservation enregistrAce (nA� ' . $id . '). Acompte versAc : ' . number_format($acompte, 0, ',', ' ') . ' Ar.'],
        ]);
    } catch (Throwable $e) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => [$e->getMessage()], 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => ['type' => 'erreur', 'texte' => 'RAcservation refusAce.'],
        ]);
    }
});

Flight::route('POST /annuler/@id', function (int $id): void {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();

    $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch();
    if ($reservation === false) {
        page([
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => 'Reservation inconnue.'],
        ]);
        return;
    }

    if ((string) $reservation['statut'] === 'ANNULEE') {
        page([
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => 'Reservation deja annulee.'],
        ]);
        return;
    }

    if ($jour >= (string) $reservation['depart']) {
        page([
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => 'Annulation refusee : sejour termine.'],
        ]);
        return;
    }

    $calcul = Annulation::calculer(
        (string) $reservation['arrivee'],
        $jour,
        (int) $reservation['net'],
        (int) $reservation['verse']
    );

    $maj = $db->prepare(
        "UPDATE reservation
         SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, date_annulation = :date_annulation
         WHERE id = :id"
    );
    $maj->execute([
        ':penalite' => $calcul['penalite'],
        ':remboursement' => $calcul['remboursement'],
        ':date_annulation' => $jour,
        ':id' => $id,
    ]);

    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Reservation annulee. Penalite : ' . number_format($calcul['penalite'], 0, ',', ' ') . ' Ar. Remboursement : ' . number_format($calcul['remboursement'], 0, ',', ' ') . ' Ar. Reste du : ' . number_format($calcul['resteDu'], 0, ',', ' ') . ' Ar.',
        ],
    ]);
});

Flight::start();
