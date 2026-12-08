<?php

require_once __DIR__ . "/../src/HelpdeskConfig.php";
require_once __DIR__ . "/../src/Ticket.php";

echo HelpdeskConfig::APPLICATION_NAME . "\n";
echo "Nombre maximal de tickets : " . HelpdeskConfig::MAX_TICKETS . "\n";
echo "Priorité par défaut : " . HelpdeskConfig::DEFAULT_PRIORITY . "\n";

$ticket = new Ticket(1, "Clavier bloqué", "Aucune touche ne répond", new Priority(HelpdeskConfig::DEFAULT_PRIORITY), "ouvert");
if ($ticket->getPriority()->getValue() !== "normale") {
    throw new RuntimeException("La priorité par défaut doit être normale.");
}
$ticket->display();
