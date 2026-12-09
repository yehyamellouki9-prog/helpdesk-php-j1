<?php

declare(strict_types=1);

/**
 * Depend de l'interface (injection par constructeur), jamais d'un canal concret :
 * ajouter un canal ne demande aucune modification de cette classe.
 */
class NotificationService
{
    public function __construct(private NotificationChannelInterface $channel)
    {
    }

    public function notify(string $recipient, string $message): void
    {
        $this->channel->send($recipient, $message);
    }
}
