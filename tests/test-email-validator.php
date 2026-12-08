<?php

require_once __DIR__ . "/../src/EmailValidator.php";

$cases = ["alice@example.test" => true, "alice.example.test" => false, "" => false];
foreach ($cases as $email => $expected) {
    $valid = EmailValidator::isValid($email);
    if ($valid !== $expected) {
        throw new RuntimeException("Résultat de validation inattendu.");
    }
    echo ($email === "" ? "(chaîne vide)" : $email) . " : " . ($valid ? "valide" : "invalide") . "\n";
}
