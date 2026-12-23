<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Nouvel entretien';
$erreurs = [];
$vehicules = [];

$vehicule_id   = filter_var($_GET['vehicule_id'] ?? '', FILTER_VALIDATE_INT);
$type          = '';
$date_prevue   = '';
$date_realisee = '';
$cout          = '0';

try {
    $vehicules = db()->query(
        'SELECT id, immatriculation, marque, modele FROM vehicule ORDER BY immatriculation'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Liste véhicules (entretien) : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les véhicules pour le moment.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicule_id   = filter_var($_POST['vehicule_id'] ?? '', FILTER_VALIDATE_INT);
    $type          = trim($_POST['type_entretien'] ?? '');
    $date_prevue   = trim($_POST['date_prevue'] ?? '');
    $date_realisee = trim($_POST['date_realisee'] ?? '');
    $cout          = trim($_POST['cout'] ?? '');

    if ($vehicule_id === false || $vehicule_id <= 0) {
        $erreurs[] = 'Choisissez un véhicule.';
    }
    if (mb_strlen($type) < 2 || mb_strlen($type) > 40) {
        $erreurs[] = 'Le type d\'entretien doit contenir entre 2 et 40 caractères.';
    }
    if (!date_valide($date_prevue)) {
        $erreurs[] = 'La date prévue n\'est pas valide (AAAA-MM-JJ).';
    }
    if ($date_realisee !== '' && !date_valide($date_realisee)) {
        $erreurs[] = 'La date réalisée n\'est pas valide (AAAA-MM-JJ).';
    }
    $cout_int = filter_var($cout, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($cout_int === false) {
        $erreurs[] = 'Le coût doit être un entier positif ou nul, en centimes.';
    }

    if (empty($erreurs)) {
        try {
            $requete = db()->prepare('SELECT COUNT(*) FROM vehicule WHERE id = :id');
            $requete->execute(['id' => $vehicule_id]);
            if ((int) $requete->fetchColumn() === 0) {
                $erreurs[] = 'Ce véhicule n\'existe pas.';
            } else {
                $requete = db()->prepare(
                    'INSERT INTO entretien (vehicule_id, type_entretien, date_prevue, date_realisee, cout)
                     VALUES (:vehicule_id, :type, :prevue, :realisee, :cout)'
                );
                $requete->execute([
                    'vehicule_id' => $vehicule_id,
                    'type'        => $type,
                    'prevue'      => $date_prevue,
                    'realisee'    => $date_realisee === '' ? null : $date_realisee,
                    'cout'        => $cout_int,
                ]);
                redirect(BASE_URL . '/entretiens/index.php?vehicule_id=' . $vehicule_id);
            }
        } catch (PDOException $ex) {
            error_log('Ajout entretien : ' . $ex->getMessage());
            $erreurs[] = 'Une erreur est survenue. Merci de réessayer plus tard.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($erreurs)): ?>
    <ul class="bg-red-100 text-red-800 text-sm p-3 rounded mb-4 list-disc list-inside">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?> </li>
         <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="max-w-md space-y-3 text-sm">
    <div>
        <label class="block mb-1">Véhicule</label>
        <select name="vehicule_id" class="w-full border rounded px-3 py-2">
            <option value="">Choisir...</option>
            <?php foreach ($vehicules as $v): ?>
                <option value="<?= e($v['id']) ?>" <?= (int) $v['id'] === (int) $vehicule_id ? 'selected' : '' ?>>
                    <?= e($v['immatriculation'] . ' - ' . $v['marque'] . ' ' . $v['modele']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block mb-1">Type d'entretien (2 à 40 caractères)</label>
        <input type="text" name="type_entretien" value="<?= e($type) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Date prévue</label>
        <input type="date" name="date_prevue" value="<?= e($date_prevue) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Date réalisée (facultatif)</label>
        <input type="date" name="date_realisee" value="<?= e($date_realisee) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Coût (centimes, 0 ou plus)</label>
        <input type="text" name="cout" value="<?= e($cout) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div class="pt-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
        <a href="<?= BASE_URL ?>/entretiens/index.php" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>