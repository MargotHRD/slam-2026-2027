<?php
// Tests automatiques de SupportDesk, à partir des règles de la consigne.
// Prérequis : la base "supportdesk" vient d'être réimportée depuis sql/base.sql.
// Lancement (depuis le dossier SupportDesk) : C:\xampp\php\php.exe tests\test_incidents.php

require_once __DIR__ . '/../Controleur/Controleur.php';

$controleur = new Controleur();
$echecs = 0;

function verifier($nom, $condition)
{
    global $echecs;

    if ($condition) {
        echo 'OK     ' . $nom . PHP_EOL;
    } else {
        echo 'ECHEC  ' . $nom . PHP_EOL;
        $echecs++;
    }
}

// Test 0 : la connexion à la base fonctionne
verifier('Connexion à la base', $controleur->estConnecte());

// Test 1 : Alice (id 1) ne voit que ses 2 incidents
$alice = $controleur->selectAll_incidents(1);
$titresAlice = array_column($alice, 'titre');
verifier('Alice voit exactement 2 incidents', count($alice) === 2);
verifier('Alice voit "Wi-Fi impossible"', in_array('Wi-Fi impossible', $titresAlice, true));
verifier('Alice ne voit pas "Écran secondaire"', !in_array('Écran secondaire', $titresAlice, true));

// Test 2 : Karim (id 2) ne voit que son incident
$karim = $controleur->selectAll_incidents(2);
$titresKarim = array_column($karim, 'titre');
verifier('Karim voit exactement 1 incident', count($karim) === 1);
verifier('Karim voit "Écran secondaire"', in_array('Écran secondaire', $titresKarim, true));

// Test 3 : un utilisateur sans incident ne voit rien
verifier('Utilisateur inconnu (999) ne voit aucun incident', $controleur->selectAll_incidents(999) === []);

// Test 4 : Karim crée un incident, il est rattaché à Karim et pas à Alice
$avantKarim = count($controleur->selectAll_incidents(2));
$avantAlice = count($controleur->selectAll_incidents(1));

$erreurs = $controleur->insert_incident([
    'titre' => 'Test IA',
    'description' => 'Créé par le script de test',
    'priorite' => 'basse',
    'categorie_id' => 1,
    'bloquant' => 0
], 2);

verifier('Création valide : aucune erreur retournée', $erreurs === []);
verifier('Karim a un incident de plus', count($controleur->selectAll_incidents(2)) === $avantKarim + 1);
verifier('Le nouvel incident apparaît chez Karim', in_array('Test IA', array_column($controleur->selectAll_incidents(2), 'titre'), true));
verifier('Alice n\'a pas reçu l\'incident de Karim', count($controleur->selectAll_incidents(1)) === $avantAlice);

// Test 5 : validation, titre vide
$erreurs = $controleur->insert_incident([
    'titre' => '',
    'description' => 'Description',
    'priorite' => 'basse',
    'categorie_id' => 1,
    'bloquant' => 0
], 1);
verifier('Titre vide : message d\'erreur retourné', in_array('Le titre est obligatoire.', $erreurs, true));

// Test 6 : validation, priorité invalide
$erreurs = $controleur->insert_incident([
    'titre' => 'Titre',
    'description' => 'Description',
    'priorite' => 'urgent',
    'categorie_id' => 1,
    'bloquant' => 0
], 1);
verifier('Priorité invalide : message d\'erreur retourné', in_array('La priorité est invalide.', $erreurs, true));

// Test 7 : insertion sans utilisateur, doit être refusée par la base
$refusee = false;
try {
    $controleur->insert_incident([
        'titre' => 'Sans utilisateur',
        'description' => 'Description',
        'priorite' => 'basse',
        'categorie_id' => 1,
        'bloquant' => 0
    ], null);
} catch (Throwable $e) {
    $refusee = true;
}
verifier('Insertion sans utilisateur refusée', $refusee);

// Bilan
echo PHP_EOL;
if ($echecs === 0) {
    echo 'Bilan : tous les tests sont OK.' . PHP_EOL;
    exit(0);
}
echo 'Bilan : ' . $echecs . ' test(s) en ECHEC.' . PHP_EOL;
exit(1);