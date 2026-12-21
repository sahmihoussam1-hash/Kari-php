<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Clients';

$clients = db()->query('SELECT nom, prenom, telephone, ville FROM client ORDER BY nom')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<table class="w-full text-left">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Téléphone</th>
        <th>Ville</th>
    </tr>
    <?php foreach ($clients as $client): ?>
        <tr>
            <td><?= e($client['nom']) ?></td>
            <td><?= e($client['prenom']) ?></td>
            <td><?= e($client['telephone']) ?></td>
            <td><?= e($client['ville']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>