<?php if (!empty($siteAppearance['adblock_warning_enabled'])): ?>
<aside class="lcf-adblock-warning" data-lcf-adblock-warning data-mode="<?= e($siteAppearance['adblock_warning_mode']) ?>" role="status" aria-live="polite" hidden>
    <div class="lcf-adblock-warning-content">
        <strong><?= e($translator->get('adblock.warning.title')) ?></strong>
        <p><?= e($siteAppearance['adblock_warning_message'] !== '' ? $siteAppearance['adblock_warning_message'] : $translator->get('adblock.warning.body')) ?></p>
    </div>
    <button type="button" data-lcf-adblock-dismiss aria-label="<?= e($translator->get('adblock.warning.dismiss')) ?>">&times;</button>
</aside>
<?php endif; ?>
