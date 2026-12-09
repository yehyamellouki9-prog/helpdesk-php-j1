<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

echo "=== Demo Activite 3 : interfaces et polymorphisme ===\n\n";

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Plus de Wi-Fi.', $client);
$comment = new Comment(1, $client, 'Le probleme persiste.');
$ticket->addComment($comment);

// La meme fonction traite un Ticket puis un Comment.
displayNotification($ticket);
displayNotification($comment);

echo "\n--- Collection d'objets notifiables ---\n";
$items = [$ticket, $comment];
foreach ($items as $item) {
    displayNotification($item);
}

echo "\n--- Defi 2 : canaux de notification interchangeables ---\n";
$emailService = new NotificationService(new EmailNotificationChannel());
$inAppService = new NotificationService(new InAppNotificationChannel());
$emailService->notify('alice@example.com', $ticket->getNotificationMessage());
$inAppService->notify('Alice Martin', $ticket->getNotificationMessage());

echo "\n--- Defi 3 : affectation via AssignableInterface ---\n";
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
assignResource($ticket, $technician);
echo 'Ticket affecte a : ' . $ticket->getAssignee()?->getName() . "\n";

echo "\n--- Defi 1 : historique du ticket ---\n";
foreach ($ticket->getHistory()->getEvents() as $event) {
    echo sprintf("#%d [%s] %s\n", $event->getId(), $event->getType(), $event->getDescription());
}
