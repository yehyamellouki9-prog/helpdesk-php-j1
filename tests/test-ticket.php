<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Ticket.php';

echo "=== Tests Ticket (T01 a T09) ===\n";

// T01 / T02 : instanciation et independance
$t1 = new Ticket(1, 'Ordinateur ne demarre plus', 'Ecran noir au demarrage.', 'haute', 'ouvert');
$t2 = new Ticket(2, "Impossible d'acceder a la messagerie", 'Erreur de connexion.', 'critique', 'ouvert');
check('T01 Un ticket est instancie sans erreur', $t1 instanceof Ticket);
check('T02 Les identifiants sont differents', $t1->getId() !== $t2->getId());
check('T02 Les titres sont differents', $t1->getTitle() !== $t2->getTitle());

$t1->changeTitle('Titre modifie');
check('T02 Modifier un ticket ne touche pas l\'autre', $t2->getTitle() === "Impossible d'acceder a la messagerie");

// T03 : lecture du titre
check('T03 getTitle() retourne le titre', $t1->getTitle() === 'Titre modifie');

// T04 : modification du titre
$t1->changeTitle('Nouveau titre');
check('T04 Le nouveau titre est enregistre', $t1->getTitle() === 'Nouveau titre');

// T05 : priorite valide
$t1->changePriority('critique');
check('T05 Priorite "critique" acceptee', $t1->getPriority() === 'critique');

// T06 : priorite inconnue
checkThrows('T06 Priorite "urgente++" refusee', fn() => $t1->changePriority('urgente++'));
check('T06 La priorite n\'a pas change', $t1->getPriority() === 'critique');

// T07 : titre vide
checkThrows('T07 Titre vide refuse', fn() => $t1->changeTitle(''));
checkThrows('T07 Titre d\'espaces refuse', fn() => $t1->changeTitle('    '));
check('T07 Le titre n\'a pas change', $t1->getTitle() === 'Nouveau titre');

// Etat invalide
checkThrows('Etat invalide refuse', fn() => $t1->changeStatus('perdu'));

// T08 : fermeture
$t1->close();
check('T08 close() passe l\'etat a "ferme"', $t1->getStatus() === 'ferme');

// T09 : acces direct a une propriete privee
checkThrows(
    'T09 Acces direct a $title refuse',
    function () use ($t1) {
        $t1->title = 'hack';
    },
    Error::class
);
checkThrows(
    'T09 Lecture directe de $priority refusee',
    function () use ($t1) {
        return $t1->priority;
    },
    Error::class
);

// Defi A3 : id readonly (modification impossible meme via reflexion hors portee)
checkThrows(
    'A3 Modifier l\'id est refuse',
    function () use ($t1) {
        $t1->id = 99;
    },
    Error::class
);

// Defi A1 : date de creation
check('A1 createdAt est un DateTimeImmutable', $t1->getCreatedAt() instanceof DateTimeImmutable);
check(
    'A1 Format d/m/Y H:i',
    preg_match('#^\d{2}/\d{2}/\d{4} \d{2}:\d{2}$#', $t1->getFormattedCreationDate()) === 1
);

echo "\n--- Affichage ---\n";
$t1->display();
$t2->display();

finish();
