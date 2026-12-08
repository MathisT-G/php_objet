<?php

require_once __DIR__ . "/../src/Computer.php";

$laptop = new Computer(1, "Lenovo", "ThinkPad", true, new DateTimeImmutable("2025-03-10"));
$desktop = new Computer(2, "Dell", "OptiPlex", false, new DateTimeImmutable("2022-09-01"));

if (!$laptop->isOperational() || $desktop->isOperational()
    || $laptop->getDescription() !== "Lenovo ThinkPad, acheté le 10/03/2025"
    || $desktop->getDescription() !== "Dell OptiPlex, acheté le 01/09/2022"
) {
    throw new RuntimeException("Les caractéristiques initiales sont incorrectes.");
}

echo $laptop->getDescription() . " — opérationnel\n";
echo $desktop->getDescription() . " — hors service\n";
$laptop->markAsOutOfService();
if ($laptop->isOperational()) {
    throw new RuntimeException("Le portable doit être hors service.");
}
echo "Le portable est maintenant hors service.\n";
