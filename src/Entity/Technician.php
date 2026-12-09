<?php

declare(strict_types=1);

/** Utilisateur specialise qui prend en charge et resout les tickets. */
class Technician extends User
{
    public const SPECIALITIES = ['Réseau', 'Système', 'Support utilisateur', 'Matériel informatique'];

    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        // Initialise la partie commune de l'objet (id, nom, e-mail).
        parent::__construct($id, $name, $email);

        if (!in_array($speciality, self::SPECIALITIES, true)) {
            throw new InvalidArgumentException('Specialite invalide : ' . $speciality);
        }

        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
