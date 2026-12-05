<?php
$headerSection = $headerSection ?? 'catalog';
$headerNichesUrl = $siteUrl->niches();
if ($headerSection === 'random' || ($nicheDirectoryRandom ?? false)) {
    $headerNichesUrl .= '?' . http_build_query(array_filter([
        'view' => 'random', 'gender' => $requestedRandomGender ?? $nicheDirectoryGender ?? '',
    ], static fn ($value) => $value !== ''));
}
?>
<header class="topbar public-topbar">
    <div class="topbar-primary">
        <a class="brand" href="<?= e($siteUrl->path()) ?>"><?php require $root . '/templates/partials/brand.php'; ?></a>
        <nav class="topbar-public-actions" aria-label="<?= e($translator->get('traffic.navigation')) ?>">
            <?php if ($siteAppearance['display_mode'] !== 'random_only'): ?><a class="admin-link<?= $headerSection === 'catalog' ? ' active' : '' ?>" href="<?= e($siteUrl->path()) ?>"><?= e($translator->get('niches.catalog')) ?></a><?php endif; ?>
            <?php if ($nicheNavigationEnabled): ?><a class="admin-link<?= $headerSection === 'niches' ? ' active' : '' ?>" href="<?= e($headerNichesUrl) ?>"><?= e($translator->get('niches.nav')) ?></a><?php endif; ?>
            <?php if ($siteAppearance['display_mode'] !== 'catalog'): ?><a class="admin-link<?= $headerSection === 'random' ? ' active' : '' ?>" href="<?= e($randomBaseUrl) ?>">🎲 <?= e($siteAppearance['random_navigation_label']) ?></a><?php endif; ?>
        </nav>
    </div>
    <?php if ((bool) $config->get('admin.enabled', true)): ?><div class="topbar-actions topbar-admin-actions"><a class="admin-link" href="<?= e($siteUrl->path('admin/')) ?>"><?= e($translator->get('common.admin')) ?></a></div><?php endif; ?>
</header>
