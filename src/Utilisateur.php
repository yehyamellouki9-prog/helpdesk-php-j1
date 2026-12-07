<?php

declare(strict_types=1);

class Utilisateur
{
    private int $id;
    private string $lastName;
    private string $firstName;
    private string $email;

    public function __construct(int $id, string $lastName, string $firstName, string $email)
    {
        $this->id = $id;
        $this->lastName = $lastName;
        $this->firstName = $firstName;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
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
        echo sprintf("Utilisateur #%d | %s | %s\n", $this->id, $this->getFullName(), $this->email);
    }
}
