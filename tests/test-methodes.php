<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Ticket.php';

// Activité 3 : scénario « Problème imprimante »
echo "=== Scenario Activite 3 ===\n";

$ticket = new Ticket(10, 'Probleme imprimante', "L'imprimante du 2e etage ne repond plus.", 'normale', 'ouvert');

echo "\n-- Avant --\n";
$ticket->display();

$ticket->changeTitle('Imprimante hors service');
$ticket->changePriority('haute');
$ticket->close();

echo "\n-- Apres --\n";
$ticket->display();

check('Titre modifie', $ticket->getTitle() === 'Imprimante hors service');
check('Priorite modifiee', $ticket->getPriority() === 'haute');
check('Etat ferme', $ticket->getStatus() === 'ferme');

finish();
