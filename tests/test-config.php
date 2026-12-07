<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/HelpdeskConfig.php';
require_once __DIR__ . '/../src/Ticket.php';

echo "=== Tests HelpdeskConfig (C2) ===\n";

echo 'Application      : ' . HelpdeskConfig::APPLICATION_NAME . "\n";
echo 'Tickets maximum  : ' . HelpdeskConfig::MAX_TICKETS . "\n";
echo 'Priorite defaut  : ' . HelpdeskConfig::DEFAULT_PRIORITY . "\n";

check('APPLICATION_NAME', HelpdeskConfig::APPLICATION_NAME === 'Helpdesk');
check('MAX_TICKETS', HelpdeskConfig::MAX_TICKETS === 100);
check('DEFAULT_PRIORITY', HelpdeskConfig::DEFAULT_PRIORITY === 'normale');

$ticket = new Ticket(1, 'Ticket avec priorite par defaut', 'Test.', HelpdeskConfig::DEFAULT_PRIORITY);
check('La constante est utilisee a la creation du ticket', $ticket->getPriority() === 'normale');

finish();
