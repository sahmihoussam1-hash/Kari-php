<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titre) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="max-w-3xl mx-auto p-4">

<p>
    <a href="<?= BASE_URL ?>/index.php">Accueil</a> |
    <a href="<?= BASE_URL ?>/clients/index.php">Clients</a> |
    <a href="<?= BASE_URL ?>/vehicules/index.php">Véhicules</a> |
    <a href="<?= BASE_URL ?>/reservations/index.php">Réservations</a> |
    <a href="<?= BASE_URL ?>/paiements/index.php">Paiements</a> |
    <a href="<?= BASE_URL ?>/entretiens/index.php">Entretiens</a>
</p>
<hr class="my-4">

<h1 class="text-xl font-bold mb-4"><?= e($titre) ?></h1>