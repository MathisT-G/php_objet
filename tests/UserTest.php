<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$userIsAbstract = false;
try {
    new User(3, 'Utilisateur test', 'test@example.test');
} catch (Error $error) {
    $userIsAbstract = $error->getMessage() === 'Cannot instantiate abstract class User';
}
assert($userIsAbstract);

$client = new Client(1, 'Alice Martin', 'alice@example.test');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.test', 'Réseau');

assert($client instanceof User);
assert($client->getId() === 1);
assert($client->getName() === 'Alice Martin');
assert($client->getEmail() === 'alice@example.test');
assert($client->getDisplayName() === 'Alice Martin');
assert($client->getRole() === 'Client');

assert($technician instanceof User);
assert($technician->getId() === 2);
assert($technician->getName() === 'Karim Dupont');
assert($technician->getEmail() === 'karim@example.test');
assert($technician->getDisplayName() === 'Karim Dupont');
assert($technician->getRole() === 'Technicien');
assert($technician->getSpeciality() === 'Réseau');

echo "Tests de l’héritage réussis.\n";
