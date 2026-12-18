<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

/**
 * Réaffiche la page unique avec un message (succès ou erreur).
 */
function afficherAccueil(PDO $pdo, ?string $message, string $type, array $saisie, string $dateJour): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();
    afficherAccueil($pdo, null, 'succes', [], '2026-03-02');
});

// T1 : enregistrement d'une réservation (niveau 1 : montant = 0).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data;

    $saisie = [
        'client' => trim((string) ($donnees['client'] ?? '')),
        'menu' => trim((string) ($donnees['menu'] ?? '')),
        'couverts' => trim((string) ($donnees['couverts'] ?? '')),
        'date_debut' => trim((string) ($donnees['date_debut'] ?? '')),
        'date_fin' => trim((string) ($donnees['date_fin'] ?? '')),
    ];
    $dateJour = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    // Ordre imposé : R1, puis R2, puis R3, puis R4. Le premier refus s'affiche seul.
    $erreur = Validation::verifierR1($saisie['client'], $saisie['couverts'], $saisie['menu'], $pdo)
        ?? Validation::verifierR2($saisie['date_debut'], $saisie['date_fin'])
        ?? Disponibilite::verifierR3($dateJour, $saisie['date_debut'])
        ?? Disponibilite::verifierR4($pdo, $saisie['date_debut'], $saisie['date_fin'], (int) $saisie['couverts']);

    if ($erreur !== null) {
        afficherAccueil($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $insertion = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, remboursement)
         VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?, 0)"
    );
    $insertion->execute([
        $saisie['client'],
        $saisie['menu'],
        (int) $saisie['couverts'],
        $saisie['date_debut'],
        $saisie['date_fin'],
        $dateJour,
    ]);

    $numero = (int) $pdo->lastInsertId();
    afficherAccueil($pdo, "Réservation n°$numero enregistrée pour " . $saisie['client'] . '.', 'succes', [], $dateJour);
});

// Les routes du niveau 2 (annulation) seront ajoutées ici, avant Flight::start().

Flight::start();