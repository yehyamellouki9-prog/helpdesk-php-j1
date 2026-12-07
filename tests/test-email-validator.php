<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/EmailValidator.php';

echo "=== Tests EmailValidator (C3) ===\n";

$cases = [
    'alice@example.test' => true,
    'adresse-invalide' => false,
    '' => false,
];

foreach ($cases as $email => $expected) {
    $result = EmailValidator::isValid($email);
    echo sprintf("\"%s\" => %s\n", $email, $result ? 'valide' : 'invalide');
    check('Resultat attendu pour "' . $email . '"', $result === $expected);
}

finish();
