<?php
require_once __DIR__ . '/../config/db.php';

$statutsAutorises = ['enattente', 'confirmee', 'encours', 'terminee', 'annulee'];
$pdo              = db();
$erreurs          = [];

// Valeurs par défaut (pour réafficher le formulaire en cas d'erreur)
$client_id          = '';
$vehicule_id        =     '';
$date_debut         = '';
$date_fin           =    '';
$prix_jour_applique = '';
$caution            = '0';
$statut             =    'enattente';

// Chargement des clients et véhicules pour les <select>
$clients   = [];
$vehicules = [];
try {
    $clients   = $pdo->query('SELECT id, nom, prenom FROM client ORDER BY nom, prenom')->fetchAll();
    $vehicules = $pdo->query('SELECT id, immatriculation, marque, modele, prix_jour FROM vehicule ORDER BY immatriculation')->fetchAll();
} catch (PDOException $ex) {
    error_log('Erreur chargement listes réservation : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les clients ou les véhicules pour le moment.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id          = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicule_id        = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);
    $date_debut         = trim($_POST['date_debut'] ?? '');
    $date_fin           = trim($_POST['date_fin'] ?? '');
    $prix_jour_applique = filter_input(INPUT_POST, 'prix_jour_applique', FILTER_VALIDATE_INT);
    $caution            = filter_input(INPUT_POST, 'caution', FILTER_VALIDATE_INT);
    $statut             = trim($_POST['statut'] ?? 'enattente');

    // 1. Vérification des clés étrangères
    if (!$client_id || $client_id <= 0) {
        $erreurs[] = 'Veuillez sélectionner un client valide.';
    }
    if (!$vehicule_id || $vehicule_id <= 0) {
        $erreurs[] = 'Veuillez sélectionner un véhicule valide.';
    }

    // 2. Vérification du format et de l'ordre des dates (date_fin > date_debut)
    $dDebut = DateTimeImmutable::createFromFormat('Y-m-d', $date_debut);
    $dFin   = DateTimeImmutable::createFromFormat('Y-m-d', $date_fin);
    $dateDebutValide = $dDebut && $dDebut->format('Y-m-d') === $date_debut;
    $dateFinValide   = $dFin && $dFin->format('Y-m-d') === $date_fin;

    if (!$dateDebutValide) {
        $erreurs[] = 'La date de début doit être au format AAAA-MM-JJ.';
    }
    if (!$dateFinValide) {
        $erreurs[] = 'La date de fin doit être au format AAAA-MM-JJ.';
    }
    if ($dateDebutValide && $dateFinValide && $dFin <= $dDebut) {
        $erreurs[] = 'La date de fin doit être strictement postérieure à la date de début.';
    }

    // 3. Vérification des montants en centimes
    if ($prix_jour_applique === false || $prix_jour_applique < 20000 || $prix_jour_applique > 80000) {
        $erreurs[] = 'Le prix par jour appliqué doit être un entier compris entre 20 000 et 80 000 centimes.';
    }
    if ($caution === false || $caution < 0 || $caution > 500000) {
        $erreurs[] = 'La caution doit être un entier compris entre 0 et 500 000 centimes.';
    }

    // 4. Vérification du statut
    if (!in_array($statut, $statutsAutorises, true)) {
        $erreurs[] = 'Le statut sélectionné n’est pas valide.';
    }

       // 5. Vérification d'existence en base + insertion
    if (empty($erreurs)) {
        try {
            $requete = $pdo->prepare('SELECT COUNT(*) FROM client WHERE id = :id');
            $requete->execute(['id' => $client_id]);
            if ((int) $requete->fetchColumn() === 0) {
                $erreurs[] = 'Le client sélectionné n’existe pas.';
            }

            $requete = $pdo->prepare('SELECT COUNT(*) FROM vehicule WHERE id = :id');
            $requete->execute(['id' => $vehicule_id]);
            if ((int) $requete->fetchColumn() === 0) {
                $erreurs[] = 'Le véhicule sélectionné n’existe pas.';
            }

            // 6. Le véhicule ne doit pas être déjà réservé sur ces dates
            if (empty($erreurs) && $statut !== 'annulee') {
                $requete = $pdo->prepare(
                    'SELECT COUNT(*) FROM reservation
                     WHERE vehicule_id = :vehicule_id
                       AND statut <> \'annulee\'
                       AND date_debut < :fin
                       AND date_fin > :debut'
                );
                $requete->execute([
                    'vehicule_id' => $vehicule_id,
                    'fin'         => $date_fin,
                    'debut'       => $date_debut,
                ]);
                if ((int) $requete->fetchColumn() > 0) {
                    $erreurs[] = 'Ce véhicule est déjà réservé sur ces dates.';
                }
            }

            // 7. Tout est bon : on enregistre
            if (empty($erreurs)) {
                $requete = $pdo->prepare(
                    'INSERT INTO reservation
                        (client_id, vehicule_id, date_debut, date_fin, prix_jour_applique, caution, statut)
                     VALUES
                        (:client_id, :vehicule_id, :date_debut, :date_fin, :prix, :caution, :statut)'
                );
                $requete->execute([
                    'client_id'   => $client_id,
                    'vehicule_id' => $vehicule_id,
                    'date_debut'  => $date_debut,
                    'date_fin'    => $date_fin,
                    'prix'        => $prix_jour_applique,
                    'caution'     => $caution,
                    'statut'      => $statut,
                ]);
                redirect(BASE_URL . '/reservations/index.php');
            }
        } catch (PDOException $ex) {
            error_log('Ajout réservation : ' . $ex->getMessage());
            $erreurs[] = 'Une erreur est survenue. Merci de réessayer plus tard.';
        }
    }
}

$titre = 'Nouvelle réservation';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($erreurs)): ?>
    <ul class="bg-red-100 text-red-800 text-sm p-3 rounded mb-4 list-disc list-inside">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="max-w-md space-y-3 text-sm">
    <div>
        <label class="block mb-1">Client</label>
        <select name="client_id" class="w-full border rounded px-3 py-2">
            <option value="">Choisir...</option>
            <?php foreach ($clients as $c): ?>
                <option value="<?= e($c['id']) ?>" <?= (int) $c['id'] === (int) $client_id ? 'selected' : '' ?>>
                    <?= e($c['nom'] . ' ' . $c['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block mb-1">Véhicule</label>
        <select name="vehicule_id" class="w-full border rounded px-3 py-2">
            <option value="">Choisir...</option>
            <?php foreach ($vehicules as $v): ?>
                <option value="<?= e($v['id']) ?>" <?= (int) $v['id'] === (int) $vehicule_id ? 'selected' : '' ?>>
                    <?= e($v['immatriculation'] . ' - ' . $v['marque'] . ' ' . $v['modele'] . ' (' . $v['prix_jour'] . ' centimes/jour)') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block mb-1">Date de début</label>
        <input type="date" name="date_debut" value="<?= e((string) $date_debut) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Date de fin</label>
        <input type="date" name="date_fin" value="<?= e((string) $date_fin) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Prix par jour appliqué (centimes, 20000 à 80000)</label>
        <input type="text" name="prix_jour_applique" value="<?= e((string) $prix_jour_applique) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Caution (centimes, 0 à 500000)</label>
        <input type="text" name="caution" value="<?= e((string) $caution) ?>" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block mb-1">Statut</label>
        <select name="statut" class="w-full border rounded px-3 py-2">
            <?php foreach ($statutsAutorises as $s): ?>
                <option value="<?= e($s) ?>" <?= $s === $statut ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="pt-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
        <a href="<?= BASE_URL ?>/reservations/index.php" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>