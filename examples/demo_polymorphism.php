<?php

require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/displayNotification.php';

$ticket = new Ticket(12, 'Connexion impossible', 'Pas de réseau', new Priority('normale'), 'ouvert');
$comment = new Comment('Je vérifie le routeur.', $ticket);
$ticket->addComment($comment);

displayNotification($ticket);
displayNotification($comment);
