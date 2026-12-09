<?php

declare(strict_types=1);

/**
 * Classe finale : elle ne peut pas etre etendue (heritee), car son format de
 * reference est une regle du systeme qu'aucune sous-classe ne doit alterer.
 */
final class TicketReferenceGenerator
{
    public const PREFIX = 'TICKET-';
    public const MAX_ID = 99999;

    public function generate(int $ticketId): string
    {
        if ($ticketId < 1 || $ticketId > self::MAX_ID) {
            throw new InvalidArgumentException('Identifiant hors limites (1 a ' . self::MAX_ID . ') : ' . $ticketId);
        }

        return self::PREFIX . str_pad((string) $ticketId, 5, '0', STR_PAD_LEFT);
    }
}
