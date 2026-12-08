<?php

require_once __DIR__ . "/../src/Ticket.php";

$basse = new Priority("basse");
$normale = new Priority("normale");
$haute = new Priority("haute");
$critique = new Priority("critique");

if ($haute->getValue() !== "haute") {
    throw new RuntimeException("La valeur de la priorité est incorrecte.");
}

try {
    new Priority("urgente++");
    throw new RuntimeException("Une priorité invalide doit être refusée.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}

if (!$normale->isHigherThan($basse) || !$haute->isHigherThan($normale)
    || !$critique->isHigherThan($haute) || $basse->isHigherThan($critique)
    || $haute->isHigherThan(new Priority("haute"))
) {
    throw new RuntimeException("La comparaison des priorités est incorrecte.");
}

$ticket = new Ticket(1, "Écran noir", "Aucun affichage", $haute, "ouvert");
if ($ticket->getPriority() !== $haute) {
    throw new RuntimeException("Le ticket doit stocker son objet Priority.");
}

$ticket->changePriority($critique);
if ($ticket->getPriority() !== $critique) {
    throw new RuntimeException("Le ticket doit garder sa nouvelle priorité.");
}
echo "Comparaison et changement de priorité : OK.\n";
