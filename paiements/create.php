<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Nouveau paiement';
$modes = ['especes', 'carte', 'virement'];
$erreurs = [];
$resume = null;

$date_paiement = date('Y-m-d');
$montant = '';
$mode = 'especes';

$reservation_id = filter_var($_GET['reservation_id'] ?? '', FILTER_VALIDATE_INT);
if ($reservation_id === false || $reservation_id <= 0) {
    redirect(BASE_URL . '/reservations/index.php');
}

try {
    $resume = reservation_resume($reservation_id);
 } catch (PDOException $ex) {
    error_log('Lecture réservation (paiement) : ' . $ex->getMessage());
    $erreurs[] = 'Une erreur est survenue. Merci de réessayer plus tard.';
}
if (!$resume && empty($erreurs)) {
    $erreurs[] = 'Cette réservation n\'existe pas.';
}

if ($resume && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_paiement = trim($_POST['date_paiement'] ?? '');
    $montant       = trim($_POST['montant'] ?? '');
    $mode          = trim($_POST['mode'] ?? '');

    if (!date_valide($date_paiement)) {
        $erreurs[] = 'La date du paiement n\'est pas valide (AAAA-MM-JJ).';
    }

    $montant_int = filter_var($montant, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($montant_int === false) {
        $erreurs[] = 'Le montant doit être un entier positif en centimes.';
    }

    if (!in_array($mode, $modes, true)) {
        $erreurs[] = 'Le mode de paiement n\'est pas valide.';
    }

    if ($resume['statut'] === 'annulee') {
        $erreurs[] = 'On ne peut pas ajouter un paiement à une réservation annulée.';
    }

    if (empty($erreurs)) {
        $reste = $resume['prix_total'] - $resume['total_paye'];
        if ($montant_int > $reste) {
            $erreurs[] = 'Montant trop élevé : il reste seulement ' . dh($reste) . ' à payer.';
        }
    }

    if (empty($erreurs)) {
        try {
            $requete = db()->prepare(
                'INSERT INTO paiement (reservation_id, date_paiement, montant, mode)
                 VALUES (:reservation_id, :date_paiement, :montant, :mode)'
            );
            $requete->execute([
                'reservation_id' => $reservation_id,
                'date_paiement'  => $date_paiement,
                'montant'        => $montant_int,
                'mode'           => $mode,
            ]);
            redirect(BASE_URL . '/paiements/index.php?reservation_id=' . $reservation_id);
        } catch (PDOException $ex) {
            error_log('Ajout paiement : ' . $ex->getMessage());
            $erreurs[] = 'Une erreur est survenue. Merci de réessayer plus tard.';
        }
    }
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

<?php if ($resume): ?>
    <?php $reste = $resume['prix_total'] - $resume['total_paye']; ?>
    <div class="text-sm mb-4 space-y-1">
        <p><strong>Réservation n° <?= e($resume['id']) ?></strong> : <?= e($resume['prenom'] . ' ' . $resume['nom']) ?>, <?= e($resume['immatriculation']) ?></p>
        <p>Prix total : <?= e(dh($resume['prix_total'])) ?> | Déjà payé : <?= e(dh($resume['total_paye'])) ?> |
           <strong>Reste : <?= e(dh($reste)) ?></strong></p>
    </div>

    <form method="post" class="max-w-md space-y-3 text-sm">
        <div>
            <label class="block mb-1">Date du paiement</label>
            <input type="date" name="date_paiement" value="<?= e($date_paiement) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Montant (en centimes)</label>
            <input type="text" name="montant" value="<?= e($montant) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Mode</label>
            <select name="mode" class="w-full border rounded px-3 py-2">
                <?php foreach ($modes as $m): ?>
                    <option value="<?= e($m) ?>" <?= $m === $mode ? 'selected' : '' ?>><?= e($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
            <a href="<?= BASE_URL ?>/paiements/index.php?reservation_id=<?= e($resume['id']) ?>" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Annuler</a>
        </div>
    </form>
<?php else: ?>
    <a href="<?= BASE_URL ?>/reservations/index.php" class="text-blue-600 underline text-sm">Retour aux réservations</a>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>