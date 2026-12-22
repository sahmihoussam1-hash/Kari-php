<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Véhicules';
$menu  = 'vehicules';

$vehicules = [];
$erreurs   = [];

try {
    $vehicules = db()->query(
        'SELECT id, immatriculation, marque, modele, annee, carburant, couleur, prix_jour, kilometrage
         FROM vehicule ORDER BY id'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Erreur lecture véhicules : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les véhicules pour le moment.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<a href="<?= BASE_URL ?>/vehicules/create.php"
   class="inline-block bg-blue-600 text-white text-sm px-4 py-2 rounded mb-4 hover:bg-blue-700">
    Nouveau véhicule
</a>

<table class="w-full text-left text-sm">
    <thead>
        <tr class="border-b font-semibold">
            <th class="py-2 pr-3">ID</th>
            <th class="pr-3">Immatriculation</th>
            <th class="pr-3">Marque</th>
            <th class="pr-3">Modèle</th>
            <th class="pr-3">Année</th>
            <th class="pr-3">Carburant</th>
            <th class="pr-3">Couleur</th>
            <th class="pr-3">Prix/jour</th>
            <th class="pr-3">Km</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vehicules as $vehicule): ?>
            <tr class="border-b">
                <td class="py-2 pr-3"><?= e($vehicule['id']) ?></td>
                <td class="pr-3"><?= e($vehicule['immatriculation']) ?></td>
                <td class="pr-3"><?= e($vehicule['marque']) ?></td>
                <td class="pr-3"><?= e($vehicule['modele']) ?></td>
                <td class="pr-3"><?= e($vehicule['annee']) ?></td>
                <td class="pr-3"><?= e($vehicule['carburant']) ?></td>
                <td class="pr-3"><?= e($vehicule['couleur']) ?></td>
                <td class="pr-3 whitespace-nowrap"><?= e(number_format($vehicule['prix_jour'] / 100, 2, ',', ' ')) ?> DH</td>
                <td class="pr-3"><?= e($vehicule['kilometrage']) ?></td>
                <td class="whitespace-nowrap">
                    <a href="<?= BASE_URL ?>/vehicules/edit.php?id=<?= e($vehicule['id']) ?>"
                       class="bg-blue-600 text-white text-xs px-2 py-1 rounded hover:bg-blue-700">Modifier</a>

                    <form method="post" action="<?= BASE_URL ?>/vehicules/delete.php" class="inline"
                          onsubmit="return confirm('Supprimer ce véhicule ?');">
                        <input type="hidden" name="id" value="<?= e($vehicule['id']) ?>">
                        <button type="submit"
                                class="bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>