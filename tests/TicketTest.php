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

$technician = new Utilisateur(2, 'Karim', 'Dupont', 'karim@example.test');
assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);
assert($otherTicket->getAssignedTechnician() === null);

$ticket->unassign();
assert($ticket->getAssignedTechnician() === null);

echo "Test de l’affectation réussi.\n";
