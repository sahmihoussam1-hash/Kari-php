<?php
require_once __DIR__ . '/config/db.php';

$nb = db()->query('SELECT COUNT(*) FROM client')->fetchColumn();
echo 'Connexion réussie. Clients dans la base : ' . e($nb);