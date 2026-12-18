<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (Niveau 3 - Midera)
 * Exécution : php concurrence.php
 */

require __DIR__ . '/src/Base.php';
require __DIR__ . '/src/Disponibilite.php';
require __DIR__ . '/src/Reservation.php';

use Bungalows\Disponibilite;

function nouvelleBase(string $fichier): void
{
    if (file_exists($fichier)) {
        @unlink($fichier);
    }
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec("INSERT INTO bungalow(id, nom, capacite, prix_base) VALUES (1, 'Ylang', 2, 120000)");
    $db = null;
}

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 200');
    return $db;
}

if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0777, true);
}

echo "=== (a) Sans verrou : double réservation possible ===\n";
$fichier = __DIR__ . '/data/concurrence-test-a.sqlite';
nouvelleBase($fichier);
$c1 = connexion($fichier);
$c2 = connexion($fichier);

$conflits1 = Disponibilite::nombreConflits($c1, 1, '2027-05-01', '2027-05-03');
$conflits2 = Disponibilite::nombreConflits($c2, 1, '2027-05-01', '2027-05-03');
echo "Conflits vus par connexion 1 : $conflits1\n";
echo "Conflits vus par connexion 2 : $conflits2\n";

if ($conflits1 === 0) {
    $stmt = $c1->prepare("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (1,'Client 1','c1@exemple.mg','2027-05-01','2027-05-03',2,0,'CONFIRMEE',240000,8000,72000,'2026-12-18')");
    $stmt->execute();
    echo "Connexion 1 a inséré sa réservation.\n";
}
if ($conflits2 === 0) {
    $stmt = $c2->prepare("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (1,'Client 2','c2@exemple.mg','2027-05-01','2027-05-03',2,0,'CONFIRMEE',240000,8000,72000,'2026-12-18')");
    $stmt->execute();
    echo "Connexion 2 a inséré sa réservation (PROBLEME : double réservation).\n";
}

$totalA = (int) $c1->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow=1 AND statut='CONFIRMEE' AND arrivee < '2027-05-03' AND '2027-05-01' < depart")->fetchColumn();
echo "Nombre de réservations confirmées en conflit : $totalA\n\n";

unset($c1, $c2);

echo "=== (b) Avec verrou BEGIN IMMEDIATE : la seconde est refusée ===\n";
$fichier = __DIR__ . '/data/concurrence-test-b.sqlite';
nouvelleBase($fichier);
$c1 = connexion($fichier);
$c2 = connexion($fichier);

$c1->exec('BEGIN IMMEDIATE');
echo "Connexion 1 : BEGIN IMMEDIATE OK (verrou pris).\n";

$ok2 = true;
try {
    $c2->exec('BEGIN IMMEDIATE');
    echo "Connexion 2 : BEGIN IMMEDIATE OK (inattendu)\n";
    $c2->exec('ROLLBACK');
} catch (Throwable $e) {
    $ok2 = false;
    echo "Connexion 2 : refusée pendant que connexion 1 est en cours.\n";
    echo "Message SQLite : " . $e->getMessage() . "\n";
}

$conflits = Disponibilite::nombreConflits($c1, 1, '2027-05-01', '2027-05-03');
if ($conflits === 0) {
    $stmt = $c1->prepare("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (1,'Client 1','c1@exemple.mg','2027-05-01','2027-05-03',2,0,'CONFIRMEE',240000,8000,72000,'2026-12-18')");
    $stmt->execute();
}
$c1->exec('COMMIT');
echo "Connexion 1 : COMMIT OK.\n";

$totalB = (int) $c1->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow=1 AND statut='CONFIRMEE'")->fetchColumn();
echo "Nombre de réservations confirmées après version protégée : $totalB\n";

unset($c1, $c2);

if ($totalA === 2 && $totalB === 1 && $ok2 === false) {
    echo "\nConclusion : sans verrou => double réservation ; avec BEGIN IMMEDIATE => deuxième refusée.\n";
    exit(0);
}

echo "\nRésultat inattendu, vérifiez le script.\n";
exit(1);
