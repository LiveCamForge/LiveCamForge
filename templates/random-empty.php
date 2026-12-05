<!doctype html><html lang="<?= e($translator->locale()) ?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($siteAppearance['random_page_title']) ?></title><meta name="robots" content="noindex,follow">
<link rel="stylesheet" href="<?= e($assetUrl('app.css')) ?>"><link rel="stylesheet" href="<?= e($assetUrl('traffic.css')) ?>"><link rel="stylesheet" href="<?= e($assetUrl('random-cam.css')) ?>">
<?php require $root . '/templates/partials/theme.php'; ?>
</head><body class="random-body">
<?php $headerSection = 'random'; require $root . '/templates/partials/public-header.php'; require $root . '/templates/partials/opportunities-nav.php'; ?>
<main class="container random-page"><section class="random-heading"><h1><?= e($siteAppearance['random_page_title']) ?></h1></section>
<?php require $root . '/templates/partials/random-filters.php'; ?>
<section class="panel random-heading"><p><?= e($translator->get('random.no_performer')) ?></p><a class="button" href="<?= e($randomNicheUrl()) ?>"><?= e($translator->get('random.clear_filters')) ?></a></section>
</main><footer><?= e($siteAppearance['footer_text'] ?: $siteAppearance['site_name']) ?></footer></body></html>
