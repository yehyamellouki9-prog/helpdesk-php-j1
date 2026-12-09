<?php

declare(strict_types=1);

/** Niveaux de priorite communs a tous les tickets : constantes et methodes statiques. */
class TicketPriority
{
    public const LOW = 'low';
    public const NORMAL = 'normal';
    public const HIGH = 'high';
    public const URGENT = 'urgent';

    /** @return string[] */
    public static function getAll(): array
    {
        return [self::LOW, self::NORMAL, self::HIGH, self::URGENT];
    }

    public static function isValid(string $priority): bool
    {
        return in_array($priority, self::getAll(), true);
    }
}
