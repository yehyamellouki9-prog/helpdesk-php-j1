<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo "=== Tests classes finales (Activite 5) ===\n";

$generator = new TicketReferenceGenerator();

foreach ([1 => 'TICKET-00001', 15 => 'TICKET-00015', 120 => 'TICKET-00120', 99999 => 'TICKET-99999'] as $id => $expected) {
    $reference = $generator->generate($id);
    echo "$id => $reference\n";
    check("generate($id) = $expected", $reference === $expected);
    check("generate($id) : cinq chiffres apres le prefixe", preg_match('/^TICKET-\d{5}$/', $reference) === 1);
}

checkThrows('Identifiant 0 refuse', fn() => $generator->generate(0));
checkThrows('Identifiant 100000 refuse', fn() => $generator->generate(100000));

check('TicketReferenceGenerator est une classe finale', (new ReflectionClass(TicketReferenceGenerator::class))->isFinal());
check('ReferenceFormatter n\'est pas finale (heritable)', !(new ReflectionClass(ReferenceFormatter::class))->isFinal());
check('ReferenceFormatter::format() est une methode finale', (new ReflectionMethod(ReferenceFormatter::class, 'format'))->isFinal());
check('format() fonctionne', (new ReferenceFormatter())->format('ticket-00015') === '[TICKET-00015]');

finish();
