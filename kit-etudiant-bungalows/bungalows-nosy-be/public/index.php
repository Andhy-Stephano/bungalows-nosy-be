<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Validation;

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
    $erreurs = [];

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
        $erreurs,
        Validation::verifierDureeEtAdultes($s['arrivee'], $s['depart'], $s['adultes'])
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

    if ($erreurs === [] && $bungalow !== false) {
        if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $s['arrivee'], $s['depart'])) {
            $erreurs[] = 'Bungalow indisponible sur cette période (réservation confirmée ou fermeture).';
        }
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    page([
        'saisie' => $s,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [['Demande', 'acceptable (niveau 1)']],
            'detail' => [],
            'reservable' => false,
        ],
        'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
    ]);
});

Flight::start();
