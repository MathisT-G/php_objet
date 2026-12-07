<?php

require_once __DIR__ . "/src/Ticket.php";
require_once __DIR__ . "/src/Utilisateur.php";

$utilisateur = new Utilisateur(1, "Alice", "Martin", "alice@example.test");

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Écran noir au démarrage", "haute", "ouvert", $utilisateur);
$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "Le réseau ne s’affiche pas", "normale", "ouvert", $utilisateur);
$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "Connexion refusée", "critique", "ouvert", $utilisateur);

echo "Avant les modifications :\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket1->changePriority("critique");
$ticket2->changeTitle("Réseau Wi-Fi introuvable");
$ticket3->close();

echo "\nAprès les modifications :\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();
