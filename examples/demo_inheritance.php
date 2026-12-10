<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$client = new Client(1, 'Alice Martin', 'alice@example.test');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.test', 'Réseau');

echo $client->getDisplayName() . ' : ' . $client->getRole() . PHP_EOL;
echo $technician->getDisplayName() . ' : ' . $technician->getRole() . PHP_EOL;
echo 'Spécialité : ' . $technician->getSpeciality() . PHP_EOL;
