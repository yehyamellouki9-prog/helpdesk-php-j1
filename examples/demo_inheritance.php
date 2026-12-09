<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

echo "=== Demo Activite 2 : heritage ===\n\n";

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// Les deux objets sont manipulables comme des User...
foreach ([$client, $technician] as $user) {
    echo sprintf(
        "%s <%s> -> role : %s\n",
        $user->getName(),
        $user->getEmail(),
        $user->getRole() // ...mais chacun garde son comportement specifique
    );
}

echo 'Specialite du technicien : ' . $technician->getSpeciality() . "\n";

echo "\nTentative d'instanciation de la classe abstraite User :\n";
try {
    new User(3, 'Interdit', 'interdit@example.com');
} catch (Error $e) {
    echo '  Refuse : ' . $e->getMessage() . "\n";
}
