<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new Client(1, 'Alice Martin', 'alice@example.test');
$priority = new Priority('normale');

$ticket = new Ticket(1, 'Panne réseau', 'Pas de connexion', $priority, 'ouvert', $user);
assert($ticket->getCreator() === $user);

$otherTicket = new Ticket(2, 'Imprimante', 'Aucun document ne sort', $priority, 'ouvert');
assert($otherTicket->getCreator() === null);

echo "Test du créateur réussi.\n";

$technician = new Technician(2, 'Karim Dupont', 'karim@example.test', 'Réseau');
assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);
assert($otherTicket->getAssignedTechnician() === null);

$ticket->unassign();
assert($ticket->getAssignedTechnician() === null);

echo "Test de l’affectation réussi.\n";

assert($ticket->getComments() === []);

$firstComment = new Comment('La connexion est coupée depuis ce matin.', $ticket);
$secondComment = new Comment('Je vérifie le routeur.', $ticket);
$ticket->addComment($firstComment);
$ticket->addComment($secondComment);

$comments = $ticket->getComments();
assert(count($comments) === 2);
assert($comments === [$firstComment, $secondComment]);
assert($otherTicket->getComments() === []);

echo "Test des commentaires réussi.\n";
