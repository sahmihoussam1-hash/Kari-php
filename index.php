<?php
require_once __DIR__ . '/config/db.php';

$titre = 'Tableau de bord';
$menu = 'accueil';

require_once __DIR__ . '/includes/header.php';
?>

<p class="text-slate-500 mb-6">Bienvenue sur l'application de gestion de l'agence Kraya.</p>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <a href="<?= BASE_URL ?>/clients/index.php" class="carte">
        <p class="text-lg font-semibold"> Clients</p>
        <p class="text-sm text-slate-500">Liste, ajout, modification</p>
    </a>
    <a href="<?= BASE_URL ?>/vehicules/index.php" class="carte">
        <p class="text-lg font-semibold"> Véhicules</p>
        <p class="text-sm text-slate-500">La flotte de l'agence</p>
    </a>
    <a href="<?= BASE_URL ?>/reservations/index.php" class="carte">
        <p class="text-lg font-semibold"> Réservations</p>
        <p class="text-sm text-slate-500">Suivi des locations</p>
    </a>
    <a href="<?= BASE_URL ?>/paiements/index.php" class="carte">
        <p class="text-lg font-semibold"> Paiements</p>
        <p class="text-sm text-slate-500">Encaissements par réservation</p>
    </a>
    <a href="<?= BASE_URL ?>/entretiens/index.php" class="carte">
        <p class="text-lg font-semibold"> Entretiens</p>
        <p class="text-sm text-slate-500">Historique par véhicule</p>
    </a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>