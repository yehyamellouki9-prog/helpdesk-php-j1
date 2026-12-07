<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Ticket.php';

echo "=== Collection de tickets (C4) ===\n";

/** @param Ticket[] $tickets */
function countCritical(array $tickets): int
{
    $n = 0;
    foreach ($tickets as $ticket) {
        if ($ticket->getPriority() === 'critique') {
            $n++;
        }
    }
    return $n;
}

/** @param Ticket[] $tickets */
function printReport(array $tickets): void
{
    echo "Nombre de tickets : " . count($tickets) . "\n";
    foreach ($tickets as $ticket) {
        echo ' - ' . $ticket->getTitle() . "\n";
    }
    echo "Tickets critiques :\n";
    foreach ($tickets as $ticket) {
        if ($ticket->getPriority() === 'critique') {
            echo ' * ' . $ticket->getTitle() . "\n";
        }
    }
}

$tickets = [
    new Ticket(1, 'Serveur de fichiers inaccessible', 'Plus de partage reseau.', 'critique'),
    new Ticket(2, 'Souris defectueuse', 'Le clic gauche ne repond plus.', 'basse'),
    new Ticket(3, 'Messagerie bloquee', 'Impossible d\'envoyer des mails.', 'critique'),
    new Ticket(4, 'Installation de logiciel', 'Demande d\'installation de VS Code.', 'normale'),
];

printReport($tickets);

// Cas : aucun ticket, un ticket, plusieurs tickets
check('Aucun ticket : 0', count([]) === 0 && countCritical([]) === 0);
check('Un ticket : 1', count([$tickets[0]]) === 1);
check('Plusieurs tickets : 4', count($tickets) === 4);
check('Au moins deux tickets critiques (2)', countCritical($tickets) === 2);

finish();
