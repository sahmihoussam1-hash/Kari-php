<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Modifier un client';
$erreurs = [];

// 1. L'identifiant dans l'adresse doit être un entier positif
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    redirect(BASE_URL . '/clients/index.php');
}

// 2. Chargement du client (requête préparée, protégée)
$client = null;
try {
    $requete = db()->prepare('SELECT * FROM client WHERE id = :id');
    $requete->execute(['id' => $id]);
    $client = $requete->fetch();
} catch (PDOException $ex) {
    error_log('Lecture client : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger ce client pour le moment.';
}

// Client introuvable (et pas d'erreur de base) : retour à la liste
if (!$client && empty($erreurs)) {
    redirect(BASE_URL . '/clients/index.php');
}

// 3. Au départ, le formulaire contient les valeurs de la base
$nom         = $client['nom'] ?? '';
$prenom      = $client['prenom'] ?? '';
$telephone   = $client['telephone'] ?? '';
$email       = $client['email'] ?? '';
$ville       = $client['ville'] ?? '';
$date_permis = $client['date_permis'] ?? '';

// 4. Formulaire envoyé : on prend ce que l'utilisateur a tapé
if ($client && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $prenom      = trim($_POST['prenom'] ?? '');
    $telephone   = trim($_POST['telephone'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $ville       = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');

    if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
        $erreurs[] = 'Le nom doit contenir entre 2 et 40 caractères.';
    }
    if (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40) {
        $erreurs[] = 'Le prénom doit contenir entre 2 et 40 caractères.';
    }
    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $erreurs[] = 'Le téléphone doit avoir le format 06XXXXXXXX.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'e-mail n\'est pas valide.';
    }
    if ($ville === '') {
        $erreurs[] = 'La ville est obligatoire.';
    }
    if (!date_valide($date_permis)) {
        $erreurs[] = 'La date du permis n\'est pas valide (AAAA-MM-JJ).';
    }

    if (empty($erreurs)) {
        try {
            $requete = db()->prepare(
                'UPDATE client
                 SET nom = :nom, prenom = :prenom, telephone = :telephone,
                     email = :email, ville = :ville, date_permis = :date_permis
                 WHERE id = :id'
            );
            $requete->execute([
                'nom'         => $nom,
                'prenom'      => $prenom,
                'telephone'   => $telephone,
                'email'       => $email === '' ? null : $email,
                'ville'       => $ville,
                'date_permis' => $date_permis,
                'id'          => $id,
            ]);
            redirect(BASE_URL . '/clients/index.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $erreurs[] = 'Ce numéro de téléphone existe déjà.';
            } else {
                error_log('Modification client : ' . $ex->getMessage());
                $erreurs[] = 'Une erreur est survenue. Merci de réessayer plus tard.';
            }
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

<?php if ($client): ?>
    <form method="post" class="max-w-md space-y-3 text-sm">
        <div>
            <label class="block mb-1">Nom</label>
            <input type="text" name="nom" value="<?= e($nom) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Prénom</label>
            <input type="text" name="prenom" value="<?= e($prenom) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Téléphone (06XXXXXXXX)</label>
            <input type="text" name="telephone" value="<?= e($telephone) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">E-mail (facultatif)</label>
            <input type="text" name="email" value="<?= e($email) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Ville</label>
            <input type="text" name="ville" value="<?= e($ville) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Date du permis</label>
            <input type="date" name="date_permis" value="<?= e($date_permis) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div class="pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
            <a href="<?= BASE_URL ?>/clients/index.php" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Annuler</a>
        </div>
    </form>
<?php else: ?>
    <a href="<?= BASE_URL ?>/clients/index.php" class="text-blue-600 underline text-sm">Retour à la liste</a>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>