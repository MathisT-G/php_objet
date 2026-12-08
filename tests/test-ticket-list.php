<?php

require_once __DIR__ . "/../src/Ticket.php";

$network = new Ticket(1, "Panne réseau", "Connexion coupée", new Priority("critique"), "ouvert");
$screen = new Ticket(2, "Écran noir", "Aucun affichage", new Priority("haute"), "ouvert");
$printer = new Ticket(3, "Imprimante bloquée", "Bourrage papier", new Priority("normale"), "ouvert");
$mail = new Ticket(4, "Messagerie inaccessible", "Connexion refusée", new Priority("critique"), "ouvert");

$cases = [
    "Aucun ticket" => [[], 0, []],
    "Un ticket" => [[$screen], 1, []],
    "Plusieurs tickets" => [[$screen, $printer], 2, []],
    "Quatre tickets dont deux critiques" => [[$network, $screen, $printer, $mail], 4, [1, 4]],
];

foreach ($cases as $label => [$tickets, $expectedCount, $expectedCriticalIds]) {
    echo "\n" . $label . "\n";
    foreach ($tickets as $ticket) {
        echo $ticket->getTitle() . "\n";
    }

    echo "Total : " . count($tickets) . "\n";
    echo "Tickets critiques :\n";
    $criticalIds = [];
    foreach ($tickets as $ticket) {
        if ($ticket->getPriority()->getValue() === "critique") {
            $criticalIds[] = $ticket->getId();
            $ticket->display();
        }
    }

    if (count($tickets) !== $expectedCount || $criticalIds !== $expectedCriticalIds) {
        throw new RuntimeException("La liste de tickets est incorrecte.");
    }
}
