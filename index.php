<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Ticket.php';
require_once __DIR__ . '/src/Utilisateur.php';

echo "=== Projet Helpdesk - Scenario de demonstration ===\n\n";

// Un collaborateur signale des problemes
$collaborateur = new Utilisateur(1, 'Martin', 'Alice', 'alice.martin@example.test');
$collaborateur->display();
echo "\n";

// 1. Creation de trois tickets
$tickets = [
    new Ticket(1, 'Ordinateur ne demarre plus', "Le PC reste sur un ecran noir au demarrage.", 'haute', 'ouvert'),
    new Ticket(2, 'Probleme de connexion Wi-Fi', 'Le Wi-Fi se deconnecte toutes les 5 minutes.', 'normale', 'ouvert'),
    new Ticket(3, 'Acces a la messagerie impossible', 'Le mot de passe est refuse par le serveur.', 'critique', 'ouvert'),
];

// 2. Affichage initial
echo "--- Etat initial ---\n";
foreach ($tickets as $ticket) {
    $ticket->display();
}

// 3. Modifications via les methodes publiques
$tickets[1]->changePriority('haute');
$tickets[0]->changeTitle('Ordinateur portable ne demarre plus');
$tickets[2]->close();

// 4. Une valeur invalide est refusee
echo "\n--- Test d'une valeur invalide ---\n";
try {
    $tickets[0]->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo 'Refuse : ' . $e->getMessage() . "\n";
}

// 5. Etat final
echo "\n--- Etat final ---\n";
foreach ($tickets as $ticket) {
    $ticket->display();
}
