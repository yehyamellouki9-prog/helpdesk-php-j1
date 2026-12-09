<?php

declare(strict_types=1);

/**
 * Fonction polymorphe : accepte n'importe quel objet notifiable
 * sans connaitre sa classe concrete (pas de instanceof).
 */
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

/**
 * Affecte une ressource a un utilisateur via le contrat AssignableInterface,
 * sans dependre de la classe Ticket.
 */
function assignResource(AssignableInterface $resource, User $user): void
{
    $resource->assignTo($user);
}
