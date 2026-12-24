<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Clients';
$erreurs = [];
$clients = [];

// Mot recherché (facultatif), limité à 40 caractères
$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) > 40) {
    $q = mb_substr($q, 0, 40);
}

try {
    $sql = 'SELECT id, nom, prenom, email, telephone, ville, date_permis FROM client';

    if ($q !== '') {
        // Les % et _ saisis par l'utilisateur sont neutralisés, puis on entoure le mot de %
        $motif = '%' . addcslashes($q, '%_\\') . '%';
        $requete = db()->prepare($sql . ' WHERE nom LIKE :q1 OR prenom LIKE :q2 ORDER BY nom, prenom');
        $requete->execute(['q1' => $motif, 'q2' => $motif]);
    } else {
        $requete = db()->query($sql . ' ORDER BY nom, prenom');
    }
    $clients = $requete->fetchAll();
} catch (PDOException $ex) {
    error_log('Liste clients : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les clients pour le moment.';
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
    <?php foreach ($clients as $c): ?>
        <tr class="border-b">
            <td class="py-2 pr-3"><?= e($c['id']) ?></td>
            <td class="pr-3"><?= e($c['nom']) ?></td>
            <td class="pr-3"><?= e($c['prenom']) ?></td>
            <td class="pr-3"><?= e($c['email']) ?></td>
            <td class="pr-3"><?= e($c['telephone']) ?></td>
            <td class="pr-3"><?= e($c['ville']) ?></td>
            <td class="pr-3"><?= e($c['date_permis']) ?></td>
            <td class="whitespace-nowrap">
                <a href="<?= BASE_URL ?>/clients/edit.php?id=<?= e($c['id']) ?>"
                   class="bg-blue-600 text-white text-xs px-2 py-1 rounded hover:bg-blue-700">Modifier</a>
                <form method="post" action="<?= BASE_URL ?>/clients/delete.php" class="inline"
                      onsubmit="return confirm('Supprimer ce client ?');">
                    <input type="hidden" name="id" value="<?= e($c['id']) ?>">
                    <button type="submit" class="bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>