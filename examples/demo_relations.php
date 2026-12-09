<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

echo "=== Demo Activite 1 : relations entre objets ===\n\n";

// 1. un utilisateur  2. un technicien
$user = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// 3. un ticket appartenant a l'utilisateur
$ticket = new Ticket(12, 'Connexion impossible', 'Le Wi-Fi ne fonctionne plus au 3e etage.', $user, 'haute');

// 4. affectation au technicien
$ticket->assignTo($technician);

// 5. deux commentaires  6. associes au ticket
$ticket->addComment(new Comment(1, $user, 'Le probleme persiste depuis ce matin.'));
$ticket->addComment(new Comment(2, $technician, 'Je regarde la borne Wi-Fi cet apres-midi.'));

// 7. affichage
$ticket->display();
