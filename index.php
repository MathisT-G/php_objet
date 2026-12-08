<?php

require_once __DIR__ . "/src/Ticket.php";
require_once __DIR__ . "/src/Utilisateur.php";

$utilisateur = new Utilisateur(1, "Alice", "Martin", "alice@example.test");

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Écran noir au démarrage", new Priority("haute"), "ouvert", $utilisateur);
$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "Le réseau ne s’affiche pas", new Priority("normale"), "ouvert", $utilisateur);
$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "Connexion refusée", new Priority("critique"), "ouvert", $utilisateur);

echo "Avant les modifications :\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket1->changePriority(new Priority("critique"));
$ticket2->changeTitle("Réseau Wi-Fi introuvable");
$ticket3->close();

echo "\nAprès les modifications :\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();
