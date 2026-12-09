<?php

declare(strict_types=1);

/** Collection ordonnee d'evenements. La liste interne est privee. */
class TicketHistory
{
    /** @var TicketEvent[] */
    private array $events = [];

    public function addEvent(TicketEvent $event): void
    {
        $this->events[] = $event; // l'ordre d'ajout est conserve
    }

    /** @return TicketEvent[] */
    public function getEvents(): array
    {
        return $this->events;
    }

    /** @return TicketEvent[] */
    public function getEventsByType(string $type): array
    {
        return array_values(array_filter(
            $this->events,
            static fn(TicketEvent $event): bool => $event->getType() === $type
        ));
    }

    public function count(): int
    {
        return count($this->events);
    }
}
