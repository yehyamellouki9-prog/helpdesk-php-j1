<?php

declare(strict_types=1);

/**
 * Message associe a un ticket.
 * Un commentaire appartient a un seul ticket (composition) : il est rattache
 * par Ticket::addComment().
 */
class Comment implements NotifiableInterface
{
    private int $id;
    private User $author;
    private string $content;
    private DateTimeImmutable $createdAt;
    private ?Ticket $ticket = null;

    public function __construct(int $id, User $author, string $content)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas etre vide.');
        }

        $this->id = $id;
        $this->author = $author;
        $this->content = trim($content);
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getTicket(): ?Ticket
    {
        return $this->ticket;
    }

    /** Appele par Ticket::addComment(). Un commentaire ne peut etre rattache qu'a un seul ticket. */
    public function attachTo(Ticket $ticket): void
    {
        if ($this->ticket !== null && $this->ticket !== $ticket) {
            throw new LogicException('Ce commentaire est deja rattache a un autre ticket.');
        }

        $this->ticket = $ticket;
    }

    public function getNotificationMessage(): string
    {
        if ($this->ticket === null) {
            return 'Un nouveau commentaire a ete ajoute.';
        }

        return sprintf('Un nouveau commentaire a ete ajoute au ticket #%d.', $this->ticket->getId());
    }
}
