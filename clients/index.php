<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Client.php';

$titre = 'Clients';
$erreurs = [];
$clients = [];

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) > 40) {
    $q = mb_substr($q, 0, 40);
}

try {
    $sql = 'SELECT id, nom, prenom, email, telephone, ville, date_permis FROM client';

    if ($q !== '') {
        $motif = '%' . addcslashes($q, '%_\\') . '%';
        $requete = db()->prepare($sql . ' WHERE nom LIKE :q1 OR prenom LIKE :q2 ORDER BY nom, prenom');
        $requete->execute(['q1' => $motif, 'q2' => $motif]);
    } else {
        $requete = db()->query($sql . ' ORDER BY nom, prenom');
    }

    foreach ($requete->fetchAll() as $ligne) {
        $clients[] = new Client($ligne['nom'], $ligne['prenom'], $ligne['telephone'], (int) $ligne['id'],
            $ligne['email'], $ligne['ville'], $ligne['date_permis']);
    }
} catch (PDOException $ex) {
    error_log('Liste clients : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les clients pour le moment.';
} catch (InvalidArgumentException $ex) {
    $erreurs[] = $ex->getMessage();
}

require_once __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($erreurs)): ?>
    <ul class="bg-red-100 text-red-800 text-sm p-3 rounded mb-4 list-disc list-inside">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="get" class="flex items-center gap-2 text-sm mb-4">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Rechercher par nom ou prénom"
           class="border rounded px-3 py-2 w-64">
    <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Rechercher</button>
    <?php if ($q !== ''): ?>
        <a href="<?= BASE_URL ?>/clients/index.php" class="text-blue-600 underline">Tout afficher</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/clients/create.php" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Nouveau client</a>
</form>

<?php if ($q !== ''): ?>
    <p class="text-sm mb-3"><?= count($clients) ?> résultat(s) pour « <?= e($q) ?> »</p>
<?php endif; ?>

<table class="w-full text-left text-sm">
    <tr class="border-b font-semibold">
        <th class="py-2 pr-3">ID</th>
        <th class="pr-3">Nom</th>
        <th class="pr-3">Prénom</th>
        <th class="pr-3">Email</th>
        <th class="pr-3">Téléphone</th>
        <th class="pr-3">Ville</th>
        <th class="pr-3">Date permis</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($clients as $client): ?>
        <tr class="border-b">
            <td class="py-2 pr-3"><?= e($client->getId()) ?></td>
            <td class="pr-3"><?= e($client->getNom()) ?></td>
            <td class="pr-3"><?= e($client->getPrenom()) ?></td>
            <td class="pr-3"><?= e($client->getEmail()) ?></td>
            <td class="pr-3"><?= e($client->getTelephone()) ?></td>
            <td class="pr-3"><?= e($client->getVille()) ?></td>
            <td class="pr-3"><?= e($client->getDatePermis()) ?></td>
            <td class="whitespace-nowrap">
                <a href="<?= BASE_URL ?>/clients/edit.php?id=<?= e($client->getId()) ?>"
                   class="bg-blue-600 text-white text-xs px-2 py-1 rounded hover:bg-blue-700">Modifier</a>
                <form method="post" action="<?= BASE_URL ?>/clients/delete.php" class="inline"
                      onsubmit="return confirm('Supprimer ce client ?');">
                    <input type="hidden" name="id" value="<?= e($client->getId()) ?>">
                    <button type="submit" class="bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php';
 ?>