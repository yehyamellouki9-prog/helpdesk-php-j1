<?php

declare(strict_types=1);

/** Canal interne a l'application, simule par un affichage. */
class InAppNotificationChannel implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        echo sprintf("[APPLICATION] Pour %s : %s\n", $recipient, $message);
    }
}
