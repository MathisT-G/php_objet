<?php

require_once __DIR__ . '/../src/Utilisateur.php';
require_once __DIR__ . '/../src/Ticket.php';

$user = new Utilisateur(1, 'Alice', 'Martin', 'alice@example.test');
$priority = new Priority('normale');

$ticket = new Ticket(1, 'Panne réseau', 'Pas de connexion', $priority, 'ouvert', $user);
assert($ticket->getCreator() === $user);

$otherTicket = new Ticket(2, 'Imprimante', 'Aucun document ne sort', $priority, 'ouvert');
assert($otherTicket->getCreator() === null);

echo "Test du créateur réussi.\n";
