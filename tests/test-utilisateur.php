<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Utilisateur.php';

echo "=== Tests Utilisateur ===\n";

$u = new Utilisateur(1, 'Martin', 'Alice', 'alice@example.test');
check('Nom complet', $u->getFullName() === 'Alice Martin');
check('E-mail lu', $u->getEmail() === 'alice@example.test');

$u->changeEmail('alice.martin@example.test');
check('E-mail modifie', $u->getEmail() === 'alice.martin@example.test');

checkThrows('E-mail invalide refuse', fn() => $u->changeEmail('pas-un-email'));
checkThrows('Constructeur refuse un e-mail invalide', fn() => new Utilisateur(2, 'Dupont', 'Karim', 'x'));

$u->display();

finish();
