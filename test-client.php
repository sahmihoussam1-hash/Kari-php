<?php
require_once __DIR__ . '/classes/Client.php';

$client = new Client('Amrani', 'Sara', '0600000001');
$client2 = new Client('Bennani', 'Karim', '0600000002');



echo htmlspecialchars($client->nomComplet()) . '<br>';
echo htmlspecialchars($client2->nomComplet());
echo '<br>' . htmlspecialchars($client->getTelephone());
