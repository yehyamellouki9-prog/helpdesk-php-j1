<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo "=== Tests des relations du Ticket (Activite 1) ===\n";

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$other = new Client(3, 'Bob Durand', 'bob@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(12, 'Connexion impossible', 'Plus de Wi-Fi.', $user, 'haute');

// 1. createur
check('Le createur est bien l\'utilisateur attendu', $ticket->getCreator() === $user);
check('Le createur n\'est pas un autre utilisateur', $ticket->getCreator() !== $other);

// 3. ticket sans affectation
check('Sans affectation : technicien null', $ticket->getAssignedTechnician() === null);
check('Sans affectation : assignee null', $ticket->getAssignee() === null);

// 2. technicien affecte
$ticket->assignTo($technician);
check('Le technicien affecte est celui selectionne', $ticket->getAssignedTechnician() === $technician);
check('getAssignee() renvoie le meme technicien', $ticket->getAssignee() === $technician);

// Retrait de l'affectation
$ticket->unassign();
check('unassign() retire l\'affectation', $ticket->getAssignedTechnician() === null);
$ticket->unassign(); // sans effet, pas d'erreur
check('unassign() sans affectation ne plante pas', $ticket->getAssignedTechnician() === null);

// Seul un technicien peut etre affecte
checkThrows('Affecter un client est refuse', fn() => $ticket->assignTo($user));

// 4 / 5 / 6. commentaires
check('Aucun commentaire au depart', count($ticket->getComments()) === 0);
$c1 = new Comment(1, $user, 'Le probleme persiste.');
$c2 = new Comment(2, $technician, 'Je regarde ca.');
$ticket->addComment($c1);
$ticket->addComment($c2);
check('Deux commentaires ajoutes', count($ticket->getComments()) === 2);
check('Les commentaires recuperes sont ceux ajoutes (ordre conserve)', $ticket->getComments() === [$c1, $c2]);
check('Le commentaire connait son ticket', $c1->getTicket() === $ticket);

// Un commentaire ne peut appartenir qu'a un seul ticket (composition)
$ticket2 = new Ticket(13, 'Autre ticket', 'Autre.', $other);
checkThrows('Un commentaire ne passe pas d\'un ticket a un autre', fn() => $ticket2->addComment($c1), LogicException::class);
checkThrows('Commentaire vide refuse', fn() => new Comment(9, $user, '   '));

// Les collections de deux tickets sont independantes
check('Les commentaires de deux tickets sont independants', count($ticket2->getComments()) === 0);

// Notification du ticket (Activite 3)
check(
    'Message de notification du ticket',
    $ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.'
);

finish();
