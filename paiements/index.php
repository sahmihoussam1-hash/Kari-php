<?php
require_once __DIR__ . '/../config/db.php';

$erreurs = [];
$resume = null;
$paiements = [];

// Sans reservation_id : liste de tous les paiements. Avec : une seule réservation.
$global = !isset($_GET['reservation_id']);
$reservation_id = null;

if (!$global) {
    $reservation_id = filter_var($_GET['reservation_id'], FILTER_VALIDATE_INT);
    if ($reservation_id === false || $reservation_id <= 0) {
        redirect(BASE_URL . '/paiements/index.php');
    }
}

$titre = $global ? 'Paiements' : 'Paiements d\'une réservation';

try {
    if ($global) {
        $paiements = db()->query(
            'SELECT p.id, p.reservation_id, p.date_paiement, p.montant, p.mode,
                    c.nom, c.prenom, v.immatriculation
             FROM paiement p
             JOIN reservation r ON r.id = p.reservation_id
             JOIN client c ON c.id = r.client_id
             JOIN vehicule v ON v.id = r.vehicule_id
             ORDER BY p.date_paiement DESC, p.id DESC'
        )->fetchAll();
    } else {
        $resume = reservation_resume($reservation_id);
        if ($resume) {
            $requete = db()->prepare(
                'SELECT id, date_paiement, montant, mode
                 FROM paiement WHERE reservation_id = :id
                 ORDER BY date_paiement, id'
            );
            $requete->execute(['id' => $reservation_id]);
            $paiements = $requete->fetchAll();
        }
    }
} catch (PDOException $ex) {
    error_log('Liste paiements : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger les paiements pour le moment.';
}

if (!$global && !$resume && empty($erreurs)) {
    $erreurs[] = 'Cette réservation n\'existe pas.';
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

<?php if ($global): ?>

    <p class="text-sm mb-3"><?= count($paiements) ?> paiement(s), total : <strong><?= e(dh(array_sum(array_column($paiements, 'montant')))) ?></strong></p>

    <table class="w-full text-left text-sm">
        <tr class="border-b font-semibold">
            <th class="py-2 pr-3">ID</th>
            <th class="pr-3">Réservation</th>
            <th class="pr-3">Client</th>
            <th class="pr-3">Véhicule</th>
            <th class="pr-3">Date</th>
            <th class="pr-3">Montant</th>
            <th>Mode</th>
        </tr>
        <?php foreach ($paiements as $p): ?>
            <tr class="border-b">
                <td class="py-2 pr-3"><?= e($p['id']) ?></td>
                <td class="pr-3">
                    <a class="text-blue-600 underline"
                       href="<?= BASE_URL ?>/paiements/index.php?reservation_id=<?= e($p['reservation_id']) ?>">
                        n° <?= e($p['reservation_id']) ?>
                    </a>
                </td>
                <td class="pr-3"><?= e($p['prenom'] . ' ' . $p['nom']) ?></td>
                <td class="pr-3"><?= e($p['immatriculation']) ?></td>
                <td class="pr-3"><?= e($p['date_paiement']) ?></td>
                <td class="pr-3 whitespace-nowrap"><?= e(dh($p['montant'])) ?></td>
                <td><?= e($p['mode']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php elseif ($resume): ?>

    <?php $reste = $resume['prix_total'] - $resume['total_paye']; ?>
    <div class="text-sm mb-4 space-y-1">
        <p><strong>Réservation n° <?= e($resume['id']) ?></strong> (<?= e($resume['statut']) ?>)</p>
        <p>Client : <?= e($resume['prenom'] . ' ' . $resume['nom']) ?> | Véhicule : <?= e($resume['immatriculation']) ?></p>
        <p>Prix total : <?= e(dh($resume['prix_total'])) ?> | Déjà payé : <?= e(dh($resume['total_paye'])) ?> |
           <strong>Reste à payer : <?= e(dh($reste)) ?></strong></p>
    </div>

    <a href="<?= BASE_URL ?>/paiements/create.php?reservation_id=<?= e($resume['id']) ?>"
       class="inline-block bg-blue-600 text-white text-sm px-4 py-2 rounded mb-4 hover:bg-blue-700">
        Ajouter un paiement
    </a>
    <a href="<?= BASE_URL ?>/paiements/index.php" class="text-blue-600 underline text-sm ml-2">Tous les paiements</a>
    <a href="<?= BASE_URL ?>/reservations/index.php" class="text-blue-600 underline text-sm ml-2">Retour aux réservations</a>

    <table class="w-full text-left text-sm">
        <tr class="border-b font-semibold">
            <th class="py-2 pr-3">ID</th>
            <th class="pr-3">Date</th>
            <th class="pr-3">Montant</th>
            <th>Mode</th>
        </tr>
        <?php foreach ($paiements as $p): ?>
            <tr class="border-b">
                <td class="py-2 pr-3"><?= e($p['id']) ?></td>
                <td class="pr-3"><?= e($p['date_paiement']) ?></td>
                <td class="pr-3 whitespace-nowrap"><?= e(dh($p['montant'])) ?></td>
                <td><?= e($p['mode']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>