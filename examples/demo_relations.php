<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new Client(1, 'Alice Martin', 'alice@example.test');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.test', 'Réseau');
$ticket = new Ticket(1, 'Panne réseau', 'Pas de connexion', new Priority('normale'), 'ouvert', $user);

$ticket->assignTo($technician);

$firstComment = new Comment('La connexion est coupée depuis ce matin.', $ticket);
$secondComment = new Comment('Je vérifie le routeur.', $ticket);
$ticket->addComment($firstComment);
$ticket->addComment($secondComment);

$ticket->display();
echo 'Technicien : ' . $ticket->getAssignedTechnician()->getDisplayName() . PHP_EOL;

echo 'Commentaires :' . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    echo '- ' . $comment->getMessage() . PHP_EOL;
}
