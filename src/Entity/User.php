<?php

declare(strict_types=1);

/**
 * Classe abstraite : informations communes a tous les utilisateurs.
 * Elle ne peut pas etre instanciee directement (voir Client et Technician).
 */
abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Le nom ne peut pas etre vide.');
        }

        $this->id = $id;
        $this->name = trim($name);
        $this->changeEmail($email);
    }

    /** Role metier de l'utilisateur : redefini dans chaque classe enfant. */
    abstract public function getRole(): string;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->getRole() . ')';
    }

    public function changeEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide : ' . $email);
        }

        $this->email = $email;
    }

    public function display(): void
    {
        echo sprintf("Utilisateur #%d | %s | %s\n", $this->id, $this->getDisplayName(), $this->email);
    }
}
