<?php

require_once __DIR__ . "/../src/Ticket.php";

$ticket = new Ticket(1, "Écran noir", "Aucun affichage", new Priority("haute"), "ouvert");

if ($ticket->getId() !== 1) {
    throw new RuntimeException("L’identifiant doit rester lisible.");
}

// La réflexion teste readonly sans que private bloque l’essai en premier.
$id = new ReflectionProperty(Ticket::class, "id");
if (!$id->isReadOnly()) {
    throw new RuntimeException("L’identifiant doit être déclaré readonly.");
}

try {
    $id->setValue($ticket, 2);
    throw new RuntimeException("L’identifiant ne doit pas pouvoir changer.");
} catch (Error $erreur) {
    echo "La modification de l’identifiant est refusée.\n";
}

if ($ticket->getId() !== 1) {
    throw new RuntimeException("L’identifiant initial doit être conservé.");
}
