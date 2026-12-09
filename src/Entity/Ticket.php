<?php

declare(strict_types=1);

class Ticket implements NotifiableInterface, AssignableInterface
{
    public const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    public const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    // Jour 1 - defi A3 : l'identifiant est readonly.
    private readonly int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    // Jour 1 - defi A1 : date de creation automatique.
    private readonly DateTimeImmutable $createdAt;

    // Jour 2 - relations entre objets
    private readonly User $creator;
    private ?Technician $assignedTechnician = null;
    /** @var Comment[] */
    private array $comments = [];
    // Jour 2 - defi 1 : historique
    private TicketHistory $history;

    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator,
        string $priority = 'normale',
        string $status = 'ouvert'
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->changePriority($priority);
        $this->assertValidStatus($status);
        $this->status = $status;
        $this->creator = $creator;
        $this->createdAt = new DateTimeImmutable();
        $this->history = new TicketHistory();

        $this->recordEvent('CREATION', 'Ticket cree par ' . $creator->getName());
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

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function getHistory(): TicketHistory
    {
        return $this->history;
    }

    // ----- Comportements metier (Jour 1) -----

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
        $this->assertValidStatus($status);

        if ($status === $this->status) {
            return;
        }

        $previous = $this->status;
        $this->status = $status;
        $this->recordEvent('STATUT', sprintf('Etat : %s -> %s', $previous, $status));
    }

    public function close(): void
    {
        $this->changeStatus('ferme');
    }

    // ----- Affectation (Jour 2) -----

    /**
     * Signature imposee par AssignableInterface (User). Seul un technicien
     * peut prendre en charge un ticket.
     */
    public function assignTo(User $user): void
    {
        if (!$user instanceof Technician) {
            throw new InvalidArgumentException('Seul un technicien peut etre affecte a un ticket.');
        }

        $this->assignedTechnician = $user;
        $this->recordEvent('ASSIGNATION', 'Ticket affecte a ' . $user->getName());
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function getAssignee(): ?User
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        if ($this->assignedTechnician === null) {
            return;
        }

        $name = $this->assignedTechnician->getName();
        $this->assignedTechnician = null;
        $this->recordEvent('DESASSIGNATION', 'Affectation retiree (' . $name . ')');
    }

    // ----- Commentaires (Jour 2) -----

    public function addComment(Comment $comment): void
    {
        $comment->attachTo($this);
        $this->comments[] = $comment;
        $this->recordEvent('COMMENTAIRE', 'Commentaire ajoute par ' . $comment->getAuthor()->getName());
    }

    /** @return Comment[] */
    public function getComments(): array
    {
        return $this->comments;
    }

    // ----- Notification (Jour 2) -----

    public function getNotificationMessage(): string
    {
        return sprintf(
            'Le ticket #%d "%s" est actuellement %s.',
            $this->id,
            $this->title,
            str_replace('_', ' ', $this->status)
        );
    }

    // ----- Affichage -----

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
        echo '  Cree par : ' . $this->creator->getDisplayName() . "\n";
        echo '  Technicien : ' . ($this->assignedTechnician?->getDisplayName() ?? 'non affecte') . "\n";
        echo '  Commentaires : ' . count($this->comments) . "\n";
        foreach ($this->comments as $comment) {
            echo '    - ' . $comment->getAuthor()->getName() . ' : ' . $comment->getContent() . "\n";
        }
    }

    // ----- Interne -----

    private function assertValidStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide : ' . $status);
        }
    }

    private function recordEvent(string $type, string $description): void
    {
        $this->history->addEvent(new TicketEvent($this->history->count() + 1, $type, $description));
    }
}
