<!doctype html>
<html lang="<?= e($translator->locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($pageRobots) ?>">
    <?php if ((bool) $config->get('seo.adult_rating', true)): ?><meta name="rating" content="adult"><?php endif; ?>
    <link rel="canonical" href="<?= e($pageCanonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($pageCanonical) ?>">
    <link rel="stylesheet" href="<?= e($assetUrl('app.css')) ?>">
    <link rel="stylesheet" href="<?= e($assetUrl('traffic.css')) ?>?v=<?= e(rawurlencode((string) $config->get('version'))) ?>">
    <link rel="stylesheet" href="<?= e($assetUrl('niches.css')) ?>?v=<?= e(rawurlencode((string) $config->get('version'))) ?>">
    <?php require $root . '/templates/partials/theme.php'; ?>
<?php require $root . '/templates/partials/adblock-assets.php'; ?>
</head>
<body>
<?php $headerSection = 'niches'; require $root . '/templates/partials/public-header.php'; require $root . '/templates/partials/opportunities-nav.php'; ?>
<main class="container niches-page">
    <section class="hero niches-hero">
        <div>
            <p class="eyebrow"><?= e($translator->get('niches.eyebrow')) ?></p>
            <h1><?= e($translator->get('niches.heading')) ?></h1>
            <p class="intro"><?= e($translator->get('niches.intro')) ?></p>
        </div>
    </section>

    <?php if ($visibleNiches === []): ?>
        <section class="empty panel">
            <h2><?= e($translator->get('niches.empty_title')) ?></h2>
            <p><?= e($translator->get('niches.empty_text')) ?></p>
        </section>
    <?php else: ?>
        <section class="niche-grid" aria-label="<?= e($translator->get('niches.heading')) ?>">
            <?php foreach ($visibleNiches as $niche): ?>
                <a class="niche-card panel" href="<?= e($nicheDirectoryRandom ? $randomNicheUrl($niche['slug'], $nicheDirectoryGender) : $siteUrl->niche($niche['slug'])) ?>">
                    <span class="niche-card-eyebrow"><?= e($niche['eyebrow']) ?></span>
                    <strong><?= e($niche['heading']) ?></strong>
                    <?php if ($niche['intro'] !== ''): ?><p><?= e($niche['intro']) ?></p><?php endif; ?>
                    <small><?= e($translator->get('niches.live_count', ['count' => (int) ($nicheCounts[$niche['slug']] ?? 0)])) ?></small>
                </a>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>
<footer><?= $siteAppearance['footer_text'] !== '' ? e($siteAppearance['footer_text']) : e($siteAppearance['site_name']) ?></footer>
<?php require $root . '/templates/partials/adblock-warning.php'; ?>
</body>
</html>
