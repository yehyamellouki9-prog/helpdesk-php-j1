<?php

declare(strict_types=1);

/** Personne qui utilise le service informatique et cree des tickets. */
class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}
