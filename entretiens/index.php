<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Entretiens';
$erreurs = [];
$vehicules = [];
$entretiens = [];

// Filtre facultatif par véhicule
$vehicule_id = filter_var($_GET['vehicule_id'] ?? '', FILTER_VALIDATE_INT);
if ($vehicule_id === false || $vehicule_id <= 0) {
    $vehicule_id = null;
}

try {
    $vehicules = db()->query(
        'SELECT id, immatriculation, marque, modele FROM vehicule ORDER BY immatriculation'
    )->fetchAll();

    $sql = 'SELECT e.id, v.immatriculation, v.marque, v.modele,
                   e.type_entretien, e.date_prevue, e.date_realisee, e.cout
            FROM entretien e
            JOIN vehicule v ON v.id = e.vehicule_id';

    if ($vehicule_id !== null) {
        $requete = db()->prepare($sql . ' WHERE e.vehicule_id = :id ORDER BY e.date_prevue DESC, e.id DESC');
        $requete->execute(['id' => $vehicule_id]);
    } else {
        $requete = db()->query($sql . ' ORDER BY e.date_prevue DESC, e.id DESC');
    }
    $entretiens = $requete->fetchAll();
} catch (PDOException $ex) {
    error_log('Liste entretiens : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les entretiens pour le moment.';
}

$cout_total = array_sum(array_column($entretiens, 'cout'));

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
    <label>Véhicule :</label>
    <select name="vehicule_id" class="border rounded px-3 py-2">
        <option value="">Tous</option>
        <?php foreach ($vehicules as $v): ?>
            <option value="<?= e($v['id']) ?>" <?= (int) $v['id'] === (int) $vehicule_id ? 'selected' : '' ?>>
                <?= e($v['immatriculation'] . ' - ' . $v['marque'] . ' ' . $v['modele']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Filtrer</button>
    <a href="<?= BASE_URL ?>/entretiens/create.php<?= $vehicule_id ? '?vehicule_id=' . e($vehicule_id) : '' ?>"
       class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Nouvel entretien</a>
</form>

<p class="text-sm mb-3"><?= count($entretiens) ?> entretien(s), coût total : <strong><?= e(dh($cout_total)) ?></strong></p>

<table class="w-full text-left text-sm">
    <tr class="border-b font-semibold">
        <th class="py-2 pr-3">ID</th>
        <th class="pr-3">Véhicule</th>
        <th class="pr-3">Type</th>
        <th class="pr-3">Date prévue</th>
        <th class="pr-3">Date réalisée</th>
        <th>Coût</th>
    </tr>
    <?php foreach ($entretiens as $en): ?>
        <tr class="border-b">
            <td class="py-2 pr-3"><?= e($en['id']) ?></td>
            <td class="pr-3"><?= e($en['immatriculation'] . ' (' . $en['marque'] . ' ' . $en['modele'] . ')') ?></td>
            <td class="pr-3"><?= e($en['type_entretien']) ?></td>
            <td class="pr-3"><?= e($en['date_prevue']) ?></td>
            <td class="pr-3"><?= $en['date_realisee'] ? e($en['date_realisee']) : 'À faire' ?></td>
            <td class="whitespace-nowrap"><?= e(dh($en['cout'])) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?> 
