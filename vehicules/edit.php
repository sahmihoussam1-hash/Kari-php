<?php
require_once __DIR__ . '/../config/db.php';

$titre = 'Modifier un véhicule';
$erreurs = [];
$carburants = ['diesel', 'essence', 'hybride', 'electrique'];

// 1. L'identifiant dans l'adresse doit être un entier positif
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    redirect(BASE_URL . '/vehicules/index.php');
}

// 2. Chargement du véhicule (requête préparée, protégée)
$vehicule = null;
try {
    $requete = db()->prepare('SELECT * FROM vehicule WHERE id = :id');
    $requete->execute(['id' => $id]);
    $vehicule = $requete->fetch();
} catch (PDOException $ex) {
    error_log('Lecture véhicule : ' . $ex->getMessage());
    $erreurs[] = 'Impossible de charger ce véhicule pour le moment.';
}

// Véhicule introuvable (et pas d'erreur de base) : retour à la liste
if (!$vehicule && empty($erreurs)) {
    redirect(BASE_URL . '/vehicules/index.php');
}

// 3. Au départ, le formulaire contient les valeurs de la base
$immatriculation = $vehicule['immatriculation'] ?? '';
$marque          = $vehicule['marque'] ?? '';
$modele          = $vehicule['modele'] ?? '';
$annee           = $vehicule['annee'] ?? '';
$carburant       = $vehicule['carburant'] ?? '';
$couleur         = $vehicule['couleur'] ?? '';
$prix_jour       = $vehicule['prix_jour'] ?? '';
$kilometrage     = $vehicule['kilometrage'] ?? '';

// 4. Formulaire envoyé : on prend ce que l'utilisateur a tapé
if ($vehicule && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $marque          = trim($_POST['marque'] ?? '');
    $modele          = trim($_POST['modele'] ?? '');
    $annee           = trim($_POST['annee'] ?? '');
    $carburant       = trim($_POST['carburant'] ?? '');
    $couleur         = trim($_POST['couleur'] ?? '');
    $prix_jour       = trim($_POST['prix_jour'] ?? '');
    $kilometrage     = trim($_POST['kilometrage'] ?? '');

    if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
        $erreurs[] = 'L\'immatriculation doit avoir le format 12345-A-6.';
    }
    if (mb_strlen($marque) < 2 || mb_strlen($marque) > 40) {
        $erreurs[] = 'La marque doit contenir entre 2 et 40 caractères.';
    }
    if (mb_strlen($modele) < 1 || mb_strlen($modele) > 40) {
        $erreurs[] = 'Le modèle doit contenir entre 1 et 40 caractères.';
    }
    if (filter_var($annee, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1990, 'max_range' => 2026]]) === false) {
        $erreurs[] = 'L\'année doit être un entier entre 1990 et 2026.';
    }
    if (!in_array($carburant, $carburants, true)) {
        $erreurs[] = 'Le carburant choisi n\'est pas valide.';
    }
    if ($couleur === '') {
        $erreurs[] = 'La couleur est obligatoire.';
    }
    if (filter_var($prix_jour, FILTER_VALIDATE_INT, ['options' => ['min_range' => 20000, 'max_range' => 80000]]) === false) {
        $erreurs[] = 'Le prix par jour doit être un entier entre 20000 et 80000 centimes.';
    }
    if (filter_var($kilometrage, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $erreurs[] = 'Le kilométrage doit être un entier positif ou nul.';
    }

    if (empty($erreurs)) {
        try {
            $requete = db()->prepare(
                'UPDATE vehicule
                 SET immatriculation = :immatriculation, marque = :marque, modele = :modele,
                     annee = :annee, carburant = :carburant, couleur = :couleur,
                     prix_jour = :prix_jour, kilometrage = :kilometrage
                 WHERE id = :id'
            );
            $requete->execute([
                'immatriculation' => $immatriculation,
                'marque'          => $marque,
                'modele'          => $modele,
                'annee'           => (int) $annee,
                'carburant'       => $carburant,
                'couleur'         => $couleur,
                'prix_jour'       => (int) $prix_jour,
                'kilometrage'     => (int) $kilometrage,
                'id'              => $id,
            ]);
            redirect(BASE_URL . '/vehicules/index.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $erreurs[] = 'Cette immatriculation existe déjà.';
            } else {
                error_log('Modification véhicule : ' . $ex->getMessage());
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

<?php if ($vehicule): ?>
    <form method="post" class="max-w-md space-y-3 text-sm">
        <div>
            <label class="block mb-1">Immatriculation (12345-A-6)</label>
            <input type="text" name="immatriculation" value="<?= e($immatriculation) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Marque</label>
            <input type="text" name="marque" value="<?= e($marque) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Modèle</label>
            <input type="text" name="modele" value="<?= e($modele) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Année</label>
            <input type="text" name="annee" value="<?= e($annee) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Carburant</label>
            <select name="carburant" class="w-full border rounded px-3 py-2">
                <option value="">Choisir...</option>
                <?php foreach ($carburants as $c): ?>
                    <option value="<?= e($c) ?>" <?= $c === $carburant ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block mb-1">Couleur</label>
            <input type="text" name="couleur" value="<?= e($couleur) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Prix par jour (en centimes, 20000 à 80000)</label>
            <input type="text" name="prix_jour" value="<?= e($prix_jour) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1">Kilométrage</label>
            <input type="text" name="kilometrage" value="<?= e($kilometrage) ?>" class="w-full border rounded px-3 py-2">
        </div>
        <div class="pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
            <a href="<?= BASE_URL ?>/vehicules/index.php" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Annuler</a>
        </div>
    </form>
<?php else: ?>
    <a href="<?= BASE_URL ?>/vehicules/index.php" class="text-blue-600 underline text-sm">Retour à la liste</a>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>