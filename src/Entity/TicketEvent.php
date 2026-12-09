<?php

declare(strict_types=1);

/** Evenement de l'historique d'un ticket (creation, affectation, commentaire...). */
class TicketEvent
{
    private int $id;
    private string $type;
    private string $description;
    private DateTimeImmutable $createdAt;

    public function __construct(int $id, string $type, string $description)
    {
        if (trim($type) === '') {
            throw new InvalidArgumentException("Le type d'evenement ne peut pas etre vide.");
        }

        $this->id = $id;
        $this->type = $type;
        $this->description = $description;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
