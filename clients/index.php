<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Liste des clients';
$menu = 'clients';

$clients = db()->query('SELECT id, nom, prenom, telephone, ville FROM client ORDER BY id DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-5">
    <a href="<?= BASE_URL ?>/clients/create.php"
       class="inline-block bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-blue-700">
        Nouveau client
    </a>
</div>

<div class="overflow-x-auto">
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Ville</th>
                <th class="text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= e($client['id']) ?></td>
                    <td class="font-medium"><?= e($client['nom']) ?></td>
                    <td><?= e($client['prenom']) ?></td>
                    <td><?= e($client['telephone']) ?></td>
                    <td><?= e($client['ville']) ?></td>
                    <td class="text-right whitespace-nowrap space-x-2">
                        <a href="<?= BASE_URL ?>/clients/edit.php?id=<?= urlencode((string) $client['id']) ?>"
                           class="inline-block bg-blue-600 text-white text-xs font-medium px-3 py-1.5 rounded hover:bg-blue-700">
                            Modifier
                        </a>
                        <a href="<?= BASE_URL ?>/clients/delete.php?id=<?= urlencode((string) $client['id']) ?>"
                           class="inline-block bg-red-600 text-white text-xs font-medium px-3 py-1.5 rounded hover:bg-red-700">
                            Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>