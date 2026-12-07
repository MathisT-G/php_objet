<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(1, 'Ordinateur ne démarre plus', 'Écran noir', 'haute', 'ouvert');
$ticket2 = new Ticket(2, 'Impossible d’accéder à la messagerie', 'Connexion refusée', 'normale', 'ouvert');

echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;