<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Computer.php';

echo "=== Tests Computer (C1) ===\n";

$pc1 = new Computer(1, 'Dell', 'Latitude 5440', true, new DateTimeImmutable('2024-03-15'));
$pc2 = new Computer(2, 'HP', 'EliteBook 840', false, new DateTimeImmutable('2021-09-01'));

check('PC1 operationnel', $pc1->isOperational() === true);
check('PC2 hors service', $pc2->isOperational() === false);
check('Description contient marque et modele', str_contains($pc1->getDescription(), 'Dell Latitude 5440'));
check('Description contient la date d\'achat', str_contains($pc1->getDescription(), '15/03/2024'));

$pc1->markAsOutOfService();
check('PC1 hors service apres markAsOutOfService()', $pc1->isOperational() === false);

echo $pc1->getDescription() . "\n";
echo $pc2->getDescription() . "\n";

finish();
