<?php

require_once __DIR__ . "/../src/Ticket.php";

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Écran noir", "haute", "ouvert");
$ticket2 = new Ticket(2, "Impossible d’accéder à la messagerie", "Connexion refusée", "normale", "ouvert");

echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n";

$imprimante = new Ticket(3, "Problème imprimante", "Aucun document ne sort", "normale", "ouvert");

echo "\nAvant :\n";
$imprimante->display();

$imprimante->changeTitle("Imprimante hors service");
$imprimante->changePriority("haute");
$imprimante->close();

echo "\nAprès :\n";
$imprimante->display();

$imprimante->changePriority("critique");
echo "Priorité acceptée : " . $imprimante->getPriority() . "\n";

try {
    $imprimante->changeTitle("");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}

try {
    $imprimante->changePriority("urgente++");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}

try {
    $imprimante->priority = "basse";
} catch (Error $erreur) {
    echo "Accès direct à la priorité refusé.\n";
}