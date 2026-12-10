<?php

require_once __DIR__ . '/../src/Utilisateur.php';
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new Utilisateur(1, 'Alice', 'Martin', 'alice@example.test');
$technician = new Utilisateur(2, 'Karim', 'Dupont', 'karim@example.test');
$ticket = new Ticket(1, 'Panne réseau', 'Pas de connexion', new Priority('normale'), 'ouvert', $user);

$ticket->assignTo($technician);

$firstComment = new Comment('La connexion est coupée depuis ce matin.', $ticket);
$secondComment = new Comment('Je vérifie le routeur.', $ticket);
$ticket->addComment($firstComment);
$ticket->addComment($secondComment);

$ticket->display();
echo 'Technicien : ' . $ticket->getAssignedTechnician()->getFullName() . PHP_EOL;

echo 'Commentaires :' . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    echo '- ' . $comment->getMessage() . PHP_EOL;
}
