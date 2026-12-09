<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

/** Capture ce qu'une fonction affiche. */
function capture(callable $fn): string
{
    ob_start();
    $fn();
    return (string) ob_get_clean();
}

echo "=== Tests interfaces et polymorphisme (Activite 3) + Defi 2 ===\n";

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Plus de Wi-Fi.', $client);
$comment = new Comment(1, $client, 'Le probleme persiste.');
$ticket->addComment($comment);

// 1 / 2 : implementation de l'interface
check('Ticket implemente NotifiableInterface', $ticket instanceof NotifiableInterface);
check('Comment implemente NotifiableInterface', $comment instanceof NotifiableInterface);

// 3 : les deux retournent un message
check('Message du ticket', $ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.');
check('Message du commentaire', $comment->getNotificationMessage() === 'Un nouveau commentaire a ete ajoute au ticket #12.');
$ticket->changeStatus('en_cours');
check('Le message reflete l\'etat (en cours)', str_contains($ticket->getNotificationMessage(), 'en cours'));

// 4 / 5 : fonction polymorphe
check('displayNotification(Ticket)', capture(fn() => displayNotification($ticket)) === $ticket->getNotificationMessage() . "\n");
check('displayNotification(Comment)', capture(fn() => displayNotification($comment)) === $comment->getNotificationMessage() . "\n");

// 6 : collection d'objets notifiables
$items = [$ticket, $comment];
$out = capture(function () use ($items) {
    foreach ($items as $item) {
        displayNotification($item);
    }
});
check('Collection : deux lignes affichees', substr_count($out, "\n") === 2);

// Un troisieme type notifiable, sans modifier displayNotification()
$custom = new class implements NotifiableInterface {
    public function getNotificationMessage(): string
    {
        return 'Message personnalise';
    }
};
check('Nouvelle classe notifiable sans toucher a la fonction', capture(fn() => displayNotification($custom)) === "Message personnalise\n");

// ----- Defi 2 : canaux de notification -----
echo "\n-- Defi 2 : NotificationService --\n";

$email = new NotificationService(new EmailNotificationChannel());
$inApp = new NotificationService(new InAppNotificationChannel());

$outEmail = capture(fn() => $email->notify('alice@example.com', 'Bonjour'));
$outInApp = capture(fn() => $inApp->notify('Alice', 'Bonjour'));
check('Canal e-mail : destinataire transmis', str_contains($outEmail, 'alice@example.com'));
check('Canal e-mail : message transmis', str_contains($outEmail, 'Bonjour'));
check('Canal interne : destinataire transmis', str_contains($outInApp, 'Alice'));
check('Canal interne : message transmis', str_contains($outInApp, 'Bonjour'));
check('Les deux canaux produisent des sorties differentes', $outEmail !== $outInApp);

// Troisieme canal fictif (SMS), sans modifier NotificationService
$sms = new class implements NotificationChannelInterface {
    /** @var string[] */
    public array $sent = [];

    public function send(string $recipient, string $message): void
    {
        $this->sent[] = $recipient . '|' . $message;
    }
};
(new NotificationService($sms))->notify('+33600000000', 'Ticket affecte');
check('Troisieme canal fictif fonctionne sans modifier le service', $sms->sent === ['+33600000000|Ticket affecte']);

// ----- Defi 3 : AssignableInterface -----
echo "\n-- Defi 3 : AssignableInterface --\n";
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
check('Ticket implemente AssignableInterface', $ticket instanceof AssignableInterface);
assignResource($ticket, $technician);
check('assignResource() affecte via le contrat', $ticket->getAssignee() === $technician);

$fake = new class implements AssignableInterface {
    private ?User $user = null;

    public function assignTo(User $user): void
    {
        $this->user = $user;
    }

    public function getAssignee(): ?User
    {
        return $this->user;
    }
};
assignResource($fake, $technician);
check('assignResource() fonctionne avec une autre classe assignable', $fake->getAssignee() === $technician);

finish();
