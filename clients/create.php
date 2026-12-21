?>

<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="etiquette">Nom</label>
        <input type="text" name="nom" value="<?= e($nom) ?>" class="champ">
    </div>
    <div>
        <label class="etiquette">Prénom</label>
        <input type="text" name="prenom" value="<?= e($prenom) ?>" class="champ">
    </div>
    <div>
        <label class="etiquette">Téléphone (06XXXXXXXX)</label>
        <input type="text" name="telephone" value="<?= e($telephone) ?>" class="champ">
    </div>
    <div>
        <label class="etiquette">E-mail (facultatif)</label>
        <input type="text" name="email" value="<?= e($email) ?>" class="champ">
    </div>
    <div>
        <label class="etiquette">Ville</label>
        <input type="text" name="ville" value="<?= e($ville) ?>" class="champ">
    </div>
    <div>
        <label class="etiquette">Date du permis</label>
        <input type="date" name="date_permis" value="<?= e($date_permis) ?>" class="champ">
    </div>
    <div class="sm:col-span-2 flex gap-3 mt-2">
        <button type="submit" class="btn">Enregistrer</button>
        <a href="<?= BASE_URL ?>/clients/index.php" class="btn-clair">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>