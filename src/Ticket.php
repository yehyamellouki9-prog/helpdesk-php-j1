<?php

declare(strict_types=1);

class Ticket
{
    public const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    public const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    // Défi A3 : l'identifiant est readonly (initialisé une seule fois).
    private readonly int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    // Défi A1 : date de création automatique.
    private readonly DateTimeImmutable $createdAt;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority = 'normale',
        string $status = 'ouvert'
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->changePriority($priority);
        $this->changeStatus($status);
        $this->createdAt = new DateTimeImmutable();
    }

    // ----- Lecture -----

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format('d/m/Y H:i');
    }

    // ----- Comportements métier -----

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = trim($newTitle);
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorite invalide : ' . $priority);
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide : ' . $status);
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    public function display(): void
    {
        echo sprintf(
            "Ticket #%d | %s | priorite : %s | etat : %s | cree le %s\n",
            $this->id,
            $this->title,
            $this->priority,
            $this->status,
            $this->getFormattedCreationDate()
        );
        echo '  ' . $this->description . "\n";
    }
}
