<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo "=== Tests historique (Defi 1) ===\n";

// Historique autonome
$history = new TicketHistory();
check('Historique vide au depart', $history->count() === 0 && $history->getEvents() === []);

$history->addEvent(new TicketEvent(1, 'CREATION', 'Ticket cree par Alice'));
$history->addEvent(new TicketEvent(2, 'ASSIGNATION', 'Ticket affecte a Karim'));
$history->addEvent(new TicketEvent(3, 'COMMENTAIRE', 'Commentaire ajoute'));

check('Trois evenements', $history->count() === 3);
check('Ordre conserve', array_map(fn(TicketEvent $e) => $e->getId(), $history->getEvents()) === [1, 2, 3]);

$assignations = $history->getEventsByType('ASSIGNATION');
check('Filtre ASSIGNATION : un resultat', count($assignations) === 1 && $assignations[0]->getDescription() === 'Ticket affecte a Karim');
check('Filtre sans resultat : collection vide', $history->getEventsByType('INCONNU') === []);
check('La date est un DateTimeImmutable', $history->getEvents()[0]->getCreatedAt() instanceof DateTimeImmutable);
checkThrows('Type d\'evenement vide refuse', fn() => new TicketEvent(9, ' ', 'x'));

// Historique alimente automatiquement par le ticket
$user = new Client(1, 'Alice Martin', 'alice@example.com');
$tech = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(1, 'Souris HS', 'Ne repond plus.', $user);
$ticket->assignTo($tech);
$ticket->addComment(new Comment(1, $user, 'Urgent svp'));
$ticket->changeStatus('en_cours');
$ticket->changeStatus('en_cours'); // sans changement : pas d'evenement
$ticket->unassign();
$ticket->close();

$types = array_map(fn(TicketEvent $e) => $e->getType(), $ticket->getHistory()->getEvents());
check(
    'Le ticket enregistre ses actions dans l\'ordre',
    $types === ['CREATION', 'ASSIGNATION', 'COMMENTAIRE', 'STATUT', 'DESASSIGNATION', 'STATUT']
);
check('Deux changements d\'etat enregistres', count($ticket->getHistory()->getEventsByType('STATUT')) === 2);

finish();
