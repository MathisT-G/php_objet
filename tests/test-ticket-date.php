<?php

require_once __DIR__ . "/../src/Ticket.php";

$before = time();
$first = new Ticket(1, "Écran noir", "Aucun affichage", new Priority("haute"), "ouvert");
$second = new Ticket(2, "Panne Wi-Fi", "Pas de réseau", new Priority("normale"), "ouvert");
$after = time();

foreach ([$first, $second] as $ticket) {
    $createdAt = $ticket->getCreatedAt();
    $timestamp = $createdAt->getTimestamp();
    if ($timestamp < $before || $timestamp > $after) {
        throw new RuntimeException("La date doit être définie à la création du ticket.");
    }

    $formatted = $ticket->getFormattedCreationDate();
    if ($formatted !== $createdAt->format("d/m/Y H:i")) {
        throw new RuntimeException("Le format de la date est incorrect.");
    }
    echo "Ticket n°" . $ticket->getId() . " créé le : " . $formatted . "\n";
}

if ($first->getCreatedAt() === $second->getCreatedAt()) {
    throw new RuntimeException("Chaque ticket doit avoir son propre objet date.");
}
