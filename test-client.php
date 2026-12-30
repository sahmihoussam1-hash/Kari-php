<?php
require_once __DIR__ . '/classes/Client.php';

$client = new Client();
$client->nom = 'Amrani';
$client->prenom = 'Sara';
$client->telephone = '0600000001';

$client2 = new Client();
$client2->nom = 'Bennani';
$client2->prenom = 'aymen';
$client2->telephone = '0600000002';

echo htmlspecialchars($client->nomComplet()) . '<br>';
echo htmlspecialchars($client2->nomComplet());
