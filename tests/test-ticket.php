<?php

require_once __DIR__ . "/../src/Ticket.php";

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Ecran noir", "haute", "ouvert");
$ticket2 = new Ticket(2, "Impossible d’accéder à la messagerie", "Connexion refusée", "normale", "ouvert");

if ($ticket1->getId() === $ticket2->getId() || $ticket1->getTitle() === $ticket2->getTitle()) {
    throw new RuntimeException("Les deux tickets doivent être distincts.");
}
$ticket1->changeTitle("Écran noir au démarrage");
if ($ticket1->getTitle() !== "Écran noir au démarrage"
    || $ticket2->getTitle() !== "Impossible d’accéder à la messagerie"
) {
    throw new RuntimeException("Les tickets doivent conserver leurs propres informations.");
}
echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n";

$imprimante = new Ticket(3, "Problème imprimante", "Aucun document ne sort", "normale", "ouvert");

echo "\nAvant :\n";
$imprimante->display();

$imprimante->changeTitle("Imprimante hors service");
$imprimante->changePriority("haute");
$imprimante->close();
if ($imprimante->getStatus() !== "ferme") {
    throw new RuntimeException("Le ticket doit être fermé.");
}

echo "\nAprès :\n";
$imprimante->display();

$imprimante->changePriority("critique");
echo "Priorité acceptée : " . $imprimante->getPriority() . "\n";

try {
    $imprimante->changeTitle("");
    throw new RuntimeException("Un titre vide doit être refusé.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}

try {
    $imprimante->changePriority("urgente++");
    throw new RuntimeException("Une priorité inconnue doit être refusée.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}

try {
    $imprimante->priority = "basse";
    throw new RuntimeException("La priorité doit être privée.");
} catch (Error $erreur) {
    echo "Accès direct à la priorité refusé.\n";
}
if ($imprimante->getTitle() !== "Imprimante hors service" || $imprimante->getPriority() !== "critique") {
    throw new RuntimeException("Les modifications refusées doivent laisser le ticket intact.");
}

$imprimante->changePriority("basse");
if ($imprimante->getPriority() !== "basse") {
    throw new RuntimeException("La priorité basse doit être enregistrée.");
}
echo "Priorité : " . $imprimante->getPriority() . "\n";
