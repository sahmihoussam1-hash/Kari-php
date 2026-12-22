<?php
require_once __DIR__ . '/../config/db.php';

$statutsAutorises =  ['enattente', 'confirmee', 'encours', 'terminee', 'annulee'];
$erreurs =  [];
$pdo = db();

// chargement de statut rapide en POST (avec PRG)
if($_SERVER ['REQUEST_METHOD'] === 'POST' && isset($_POST ['reservation_id'], $_POST ['statut'])){
    $reservationId = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
    $nouveauStatut = trim($_POST ['statut']);

    if (!$reservationId || $reservationId <= 0 || !in_array($nouveauStatut, $statusAutorises, true)) {
        $erreurs [] = 'Demande de changement de statut invalide.';
    } else {
        try {
            $stmt = $pdo->prepare('UPDATE reservation SET statut = statut WHERE id = :id');
            $stmt->execute( [
                'statut' => $nouveauStatut,
                'id'     => $reservationId,
            ]);
            redirect(BASE_URL . '/reservations/index.php');
            } catch (PDOException $ex) {
                error_log('Erreur mise a jour statut reservation :'. $ex->getMessage());
                $erreurs [] = 'Impossible de modiifer le statut pour le moment.';
            }
    }
}

// lecture des reservations avec jointures client & vehicule
$reservations = [];
try {
    $sql = 'SELECT
                r.id,
                r.date_debut,
                r.date_fin,
                r.prix_jour_applique,
                r.caution,
                r.statut,
                c.nom AS client_nom,
                c.prenom AS client_prenom,
                v.immatriculation
            FROM reservation r
            INNER JOIN client c ON c.id = r.client_id
            INNER JOIN vehicule v ON v.id = r.vehicule_id
            ORDER BY r.id DESC';
        $reservations = $pdo->query($sql)->fetchAll();
           } catch (PDOException $ex) {
            error_log('Erreur lecture reservations :'. $ex->getMessage());
            $erreurs[] = 'Impossible de charger les reservations pour le momment.';
           }

           $titre = 'Liste des reservations';
           $menu = 'reservations';

           require_once __DIR__ . '/../includes/header.php';
           ?>

           <?php if (!empty($erreurs)): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <p class="text-slate-500"><?= count($reservations) ?> réservation(s)</p>
    <a href="<?= BASE_URL ?>/reservations/create.php"
       class="inline-block bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-blue-700">
        Nouvelle réservation
    </a>
</div>

<div class="overflow-x-auto">
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Véhicule</th>
                <th>Période</th>
                <th>Prix / jour (cts)</th>
                <th>Caution (cts)</th>
                <th>Statut</th>
                <th class="text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservations)): ?>
                <tr>
                    <td colspan="8" class="text-center text-slate-500 py-6">
                        Aucune réservation enregistrée.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($reservations as $resa): ?>
                    <tr>
                        <td><?= e($resa['id']) ?></td>
                        <td class="font-medium"><?= e($resa['client_nom'] . ' ' . $resa['client_prenom']) ?></td>
                        <td><?= e($resa['immatriculation']) ?></td>
                        <td class="whitespace-nowrap">
                            <?= e($resa['date_debut']) ?> &rarr; <?= e($resa['date_fin']) ?>
                        </td>
                        <td><?= e($resa['prix_jour_applique']) ?></td>
                        <td><?= e($resa['caution']) ?></td>
                        <td>
                            <form method="post" class="flex items-center gap-2">
                                <input type="hidden" name="reservation_id" value="<?= e($resa['id']) ?>">
                                <select name="statut" class="border border-slate-300 rounded px-2 py-1 text-xs bg-white">
                                    <?php foreach ($statutsAutorises as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $resa['statut'] === $st ? 'selected' : '' ?>>
                                            <?= e($st) ?>
                                        </option>
                                        <?php endforeach; ?>
                                </select>
                                <button type="submit"
                                        class="bg-blue-600 text-white text-xs font-medium px-2.5 py-1 rounded hover:bg-blue-700">
                                    OK
                                </button>
                            </form>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="<?= BASE_URL ?>/paiements/index.php?reservation_id=<?= urlencode((string) $resa['id']) ?>"
                               class="inline-block border border-slate-300 text-xs font-medium px-3 py-1.5 rounded hover:bg-slate-50">
                                Paiements
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

