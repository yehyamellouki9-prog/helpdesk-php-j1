<?php

declare(strict_types=1);

/**
 * Classe heritable, mais dont la methode format() est finale :
 * une classe enfant peut ajouter des comportements sans pouvoir redefinir format().
 */
class ReferenceFormatter
{
    final public function format(string $reference): string
    {
        return '[' . strtoupper($reference) . ']';
    }
}
