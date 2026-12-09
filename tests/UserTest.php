<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo "=== Tests User / Client / Technician (Activite 2) ===\n";

// 1. User est abstraite
checkThrows('Impossible d\'instancier la classe abstraite User', fn() => new User(1, 'X', 'x@example.test'), Error::class);
check('User est bien abstraite', (new ReflectionClass(User::class))->isAbstract());

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// 2 / 3. nom et e-mail herites
check('Client : nom', $client->getName() === 'Alice Martin');
check('Client : e-mail', $client->getEmail() === 'alice@example.com');
check('Client : id', $client->getId() === 1);
check('Technicien : nom', $technician->getName() === 'Karim Dupont');
check('Technicien : e-mail', $technician->getEmail() === 'karim@example.com');

// 4 / 5 / 6. comportements specifiques
check('Role du client', $client->getRole() === 'Client');
check('Role du technicien', $technician->getRole() === 'Technicien');
check('Specialite du technicien', $technician->getSpeciality() === 'Réseau');
check('Nom d\'affichage', $client->getDisplayName() === 'Alice Martin (Client)');

// 7. compatibilite avec le type User
check('Client est un User', $client instanceof User);
check('Technician est un User', $technician instanceof User);

// Validation
checkThrows('E-mail invalide refuse', fn() => $client->changeEmail('pas-un-email'));
checkThrows('Nom vide refuse', fn() => new Client(3, '  ', 'a@example.test'));
checkThrows('Specialite inconnue refusee', fn() => new Technician(4, 'Z', 'z@example.test', 'Cuisine'));
$client->changeEmail('alice.martin@example.com');
check('E-mail modifie', $client->getEmail() === 'alice.martin@example.com');

echo $client->getRole() . ' / ' . $technician->getRole() . "\n";
$client->display();
$technician->display();

finish();
