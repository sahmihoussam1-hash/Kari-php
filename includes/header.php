<?php
// Liste du menu : clé de la page => [texte, adresse]
$liens = [
    'accueil'      => ['Accueil', '/index.php'],
    'clients'      => ['Clients', '/clients/index.php'],
    'vehicules'    => ['Véhicules', '/vehicules/index.php'],
    'reservations' => ['Réservations', '/reservations/index.php'],
    'paiements'    => ['Paiements', '/paiements/index.php'],
    'entretiens'   => ['Entretiens', '/entretiens/index.php'],
];
$menu = $menu ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Kraya</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Nos propres classes, écrites une seule fois pour tout le site -->
    <style type="text/tailwindcss">
        @layer components {
            .btn       { @apply inline-block bg-teal-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-teal-700; }
            .btn-clair { @apply inline-block border border-slate-300 text-sm px-4 py-2 rounded-lg hover:bg-slate-50; }
            .champ     { @apply w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400; }
            .etiquette { @apply block text-sm font-medium mb-1; }
            .erreurs   { @apply bg-red-50 border-l-4 border-red-500 text-red-800 text-sm p-4 rounded mb-6 list-disc list-inside; }
            .carte     { @apply block p-5 rounded-lg border border-slate-200 hover:border-teal-400 hover:shadow; }
            .tableau       { @apply w-full text-left text-sm; }
            .tableau th    { @apply py-3 pr-4 text-xs uppercase text-slate-500 border-b border-slate-200; }
            .tableau td    { @apply py-3 pr-4 border-b border-slate-100; }
            .tableau tr:hover td { @apply bg-slate-50; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

<header class="bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
        <a href="<?= BASE_URL ?>/index.php" class="text-xl font-bold text-teal-600">🚗 Kraya</a>
        <nav class="flex flex-wrap gap-1">
            <?php foreach ($liens as $cle => $lien): ?>
                <a href="<?= BASE_URL . $lien[1] ?>"
                   class="px-3 py-2 rounded-lg text-sm font-medium <?= $cle === $menu ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <?= e($lien[0]) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6"><?= e($titre ?? 'Kraya') ?></h1>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">