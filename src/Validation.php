<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

/**
 * T2 : règles R1 (saisies) et R2 (dates).
 * Chaque fonction renvoie null si tout est correct, sinon le message d'erreur.
 */
final class Validation
{
    /**
     * Transforme "AAAA-MM-JJ" en date, ou renvoie null si le texte n'est pas
     * une date réelle (format faux, ou jour qui n'existe pas comme 2026-02-30).
     */
    public static function lireDate(string $texte): ?DateTimeImmutable
    {
        // Le "!" remet l'heure à zéro : on ne lit jamais l'horloge du serveur.
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        // Si PHP a "corrigé" la date (30 février devenu 2 mars), le texte ne correspond plus.
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    /** R1 : nom 1 à 40 caractères, couverts entier de 1 à 50, menu existant. */
    public static function verifierR1(string $client, string $couverts, string $menu, PDO $pdo): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
        }

        $couverts = trim($couverts);
        // ctype_digit refuse "abc", "12,5", "-3" et la chaîne vide.
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $requete = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $requete->execute([$menu]);
        if ((int) $requete->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /** R2 : dates réelles au format AAAA-MM-JJ, fin pas avant début, 5 jours au plus. */
    public static function verifierR2(string $debut, string $fin): ?string
    {
        $premier = self::lireDate($debut);
        $dernier = self::lireDate($fin);

        if ($premier === null || $dernier === null) {
            return 'R2 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }

        if ($dernier < $premier) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $nbJours = $premier->diff($dernier)->days + 1; // premier et dernier jour compris
        if ($nbJours > 5) {
            return "R2 : la réservation ne peut pas dépasser 5 jours ($nbJours jours demandés).";
        }

        return null;
    }
}