<?php

require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/displayNotification.php';

$ticket = new Ticket(12, 'Connexion impossible', 'Pas de réseau', new Priority('normale'), 'ouvert');
$comment = new Comment('Je vérifie le routeur.', $ticket);

assert($ticket instanceof NotifiableInterface);
assert($comment instanceof NotifiableInterface);
assert($ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.');
assert($comment->getNotificationMessage() === 'Un nouveau commentaire a été ajouté au ticket #12.');

$ticket->close();
assert($ticket->getNotificationMessage() === 'Le ticket #12 "Connexion impossible" est actuellement ferme.');

displayNotification($ticket);
displayNotification($comment);

$items = [$ticket, $comment];
foreach ($items as $item) {
    displayNotification($item);
}

echo 'Tests des notifications réussis.' . PHP_EOL;
