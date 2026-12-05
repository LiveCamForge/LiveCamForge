<?php if (!empty($siteAppearance['adblock_warning_enabled'])): ?>
<link rel="stylesheet" href="<?= e($assetUrl('adblock-warning.css')) ?>?v=<?= e(rawurlencode((string) $config->get('version'))) ?>">
<script src="<?= e($assetUrl('adblock-warning.js')) ?>?v=<?= e(rawurlencode((string) $config->get('version'))) ?>" defer></script>
<?php endif; ?>
