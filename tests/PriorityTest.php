<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo "=== Tests TicketPriority (Activite 6) ===\n";

check('getAll() renvoie les 4 priorites', TicketPriority::getAll() === ['low', 'normal', 'high', 'urgent']);

$cases = ['low' => true, 'normal' => true, 'urgent' => true, 'critical' => false, '' => false];
foreach ($cases as $value => $expected) {
    check(
        sprintf('"%s" est %s', $value, $expected ? 'valide' : 'invalide'),
        TicketPriority::isValid($value) === $expected
    );
}

check('Constantes accessibles sans instance', TicketPriority::URGENT === 'urgent' && TicketPriority::LOW === 'low');

var_dump(TicketPriority::isValid('urgent'));

finish();
