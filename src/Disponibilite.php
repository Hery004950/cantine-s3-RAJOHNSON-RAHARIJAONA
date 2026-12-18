<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * T3 : règles R3 (délai de préparation) et R4 (disponibilité de la cuisine).
 * Chaque fonction renvoie null si tout est correct, sinon le message d'erreur.
 */
final class Disponibilite
{
    private const COUVERTS_MAX_PAR_JOUR = 120;
    private const DELAI_MINIMAL_JOURS = 2;

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour. */
    public static function verifierR3(string $dateJour, string $debut): ?string
    {
        $jour = Validation::lireDate($dateJour);
        $premier = Validation::lireDate($debut);

        if ($jour === null || $premier === null) {
            return 'R3 : la date du jour ou la date de début est invalide (AAAA-MM-JJ attendu).';
        }

        // %r donne le signe : négatif si le début est avant la date du jour.
        $ecart = (int) $jour->diff($premier)->format('%r%a');
        if ($ecart < self::DELAI_MINIMAL_JOURS) {
            return 'R3 : la réservation doit commencer au moins ' . self::DELAI_MINIMAL_JOURS
                . " jours après la date du jour (écart actuel : $ecart jour(s)).";
        }

        return null;
    }

    /**
     * R4 : pour chaque jour de la période,
     * couverts déjà réservés (réservations confirmées) + couverts demandés <= 120.
     */
    public static function verifierR4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $premier = Validation::lireDate($debut);
        $dernier = Validation::lireDate($fin);
        if ($premier === null || $dernier === null) {
            return 'R4 : dates invalides.';
        }

        // Les réservations annulées sont exclues ici : statut = 'confirmee'.
        $requete = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"
        );

        for ($jour = $premier; $jour <= $dernier; $jour = $jour->modify('+1 day')) {
            $texte = $jour->format('Y-m-d');
            $requete->execute([$texte, $texte]);
            $dejaReserves = (int) $requete->fetchColumn();

            if ($dejaReserves + $couverts > self::COUVERTS_MAX_PAR_JOUR) {
                $reste = max(0, self::COUVERTS_MAX_PAR_JOUR - $dejaReserves);
                return "R4 : le $texte, il ne reste que $reste couverts "
                    . "($dejaReserves déjà réservés sur " . self::COUVERTS_MAX_PAR_JOUR . ').';
            }
        }

        return null;
    }
}