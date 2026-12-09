<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$client = new Client(1, 'Alice Martin', 'alice@example.test');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.test', 'Réseau');

assert($client->getRole() === 'Client');
assert($technician->getRole() === 'Technicien');

echo "Test des rôles réussi.\n";
