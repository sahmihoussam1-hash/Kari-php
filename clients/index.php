<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Liste des clients';

$clients = db()->query(
    'SELECT id, nom, prenom, email, telephone, ville, date_permis FROM client ORDER BY id'
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<a href="<?= BASE_URL ?>/clients/create.php"
   class="inline-block bg-blue-600 text-white text-sm px-4 py-2 rounded mb-4 hover:bg-blue-700">
    Nouveau client
</a>

<table class="w-full text-left text-sm">
    <tr class="border-b font-semibold">
        <th class="py-2 pr-3">ID</th>
        <th class="pr-3">Nom</th>
        <th class="pr-3">Prénom</th>
        <th class="pr-3">E-mail</th>
        <th class="pr-3">Téléphone</th>
        <th class="pr-3">Ville</th>
        <th class="pr-3">Permis</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($clients as $client): ?>
        <tr class="border-b">
            <td class="py-2 pr-3"><?= e($client['id']) ?></td>
            <td class="pr-3"><?= e($client['nom']) ?></td>
            <td class="pr-3"><?= e($client['prenom']) ?></td>
            <td class="pr-3"><?= e($client['email']) ?></td>
            <td class="pr-3"><?= e($client['telephone']) ?></td>
            <td class="pr-3"><?= e($client['ville']) ?></td>
            <td class="pr-3"><?= e($client['date_permis']) ?></td>
            <td class="whitespace-nowrap">
                <a href="<?= BASE_URL ?>/clients/edit.php?id=<?= e($client['id']) ?>"
                   class="bg-blue-600 text-white text-xs px-2 py-1 rounded hover:bg-blue-700">Modifier</a>

                <form method="post" action="<?= BASE_URL ?>/clients/delete.php" class="inline"
                      onsubmit="return confirm('Supprimer ce client ?');">
                    <input type="hidden" name="id" value="<?= e($client['id']) ?>">
                    <button type="submit"
                            class="bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>