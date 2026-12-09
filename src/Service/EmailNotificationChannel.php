<?php

declare(strict_types=1);

/** Canal e-mail simule : affiche le message au lieu de l'envoyer. */
class EmailNotificationChannel implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        echo sprintf("[E-MAIL] A : %s | %s\n", $recipient, $message);
    }
}
