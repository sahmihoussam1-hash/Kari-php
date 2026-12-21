<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Clients';
$menu = 'clients';

$clients = db()->query('SELECT nom, prenom, telephone, ville FROM client ORDER BY nom')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="flex items-center justify-between mb-4">
    <p class="text-slate-500"><?= count($clients) ?> client(s)</p>
    <a href="<?= BASE_URL ?>/clients/create.php" class="btn">+ Ajouter un client</a>
</div>

<table class="tableau">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Ville</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td class="font-medium"><?= e($client['nom']) ?></td>
                <td><?= e($client['prenom']) ?></td>
                <td><?= e($client['telephone']) ?></td>
                <td><?= e($client['ville']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>