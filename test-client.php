<?php
require_once __DIR__ . '/classes/Client.php';

$client = new Client('Amrani', 'Sara', '0600000001');
$client2 = new Client('Bennani', 'Karim', '0600000002');

echo htmlspecialchars($client->nomComplet()) . '<br>';
echo htmlspecialchars($client2->nomComplet());
echo '<br>' . htmlspecialchars($client->getTelephone());

try {
    $faux = new Client('A', 'Sara', '0682304696');
    echo '<br>Client créé';
} catch (InvalidArgumentException $e) {
    echo '<br>' . htmlspecialchars($e->getMessage());
}

try {
    $faux2 = new Client('Amrani', 'Sara', '1234');
    echo '<br>Client créé';
} catch (InvalidArgumentException $e) {
    echo '<br>' . htmlspecialchars($e->getMessage());
}

try {
    $c = new Client('1234', 'Houssam', '0600000003');
    echo "ERREUR : le client 1234 a été créé !";
} catch (InvalidArgumentException $e) {
    echo "OK, bloqué : " . $e->getMessage();
}