<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Suppression d\'un client';

// Cette page n'accepte que l'envoi d'un formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/clients/index.php');
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    redirect(BASE_URL . '/clients/index.php');
}

$message = '';

try {
    // Le client a-t-il des réservations ?
    $requete = db()->prepare('SELECT COUNT(*) FROM reservation WHERE client_id = :id');
    $requete->execute(['id' => $id]);
    $nb = (int) $requete->fetchColumn();

    if ($nb > 0) {
        $message = 'Suppression refusée : ce client a ' . $nb . ' réservation(s).';
    } else {
        $requete = db()->prepare('DELETE FROM client WHERE id = :id');
        $requete->execute(['id' => $id]);
        redirect(BASE_URL . '/clients/index.php');
    }
} catch (PDOException $ex) {
    error_log('Suppression client : ' . $ex->getMessage());
    $message = 'Une erreur est survenue. Merci de réessayer plus tard.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<p class="bg-red-100 text-red-800 text-sm p-3 rounded mb-4"><?= e($message) ?></p>

<a href="<?= BASE_URL ?>/clients/index.php" class="bg-gray-200 text-sm px-4 py-2 rounded hover:bg-gray-300">
    Retour à la liste
</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>