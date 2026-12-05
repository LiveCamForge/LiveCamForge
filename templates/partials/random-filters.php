<?php if (count($performerTypes) > 1): ?>
<nav class="random-genders" aria-label="<?= e($translator->get('filters.gender')) ?>">
    <a href="<?= e($randomNicheUrl($nicheSlug)) ?>" class="<?= $requestedRandomGender === '' ? 'active' : '' ?>"><?= e($translator->get('random.any')) ?></a>
    <?php foreach ($performerTypes as $type): ?><a href="<?= e($randomNicheUrl($nicheSlug, $type)) ?>" class="<?= $requestedRandomGender === $type ? 'active' : '' ?>"><?= e($translator->get('filters.' . $performerTypeTranslationKeys[$type])) ?></a><?php endforeach; ?>
</nav>
<?php endif; ?>
<?php if ($activeNiche !== null): ?>
<nav class="random-niche-summary" aria-label="<?= e($translator->get('niches.nav')) ?>">
    <span><?= e($translator->get('random.niche_label')) ?>: <strong><?= e($activeNiche['heading']) ?></strong></span>
    <a href="<?= e($headerNichesUrl) ?>"><?= e($translator->get('random.change_niche')) ?></a>
    <a href="<?= e($randomNicheUrl('', $requestedRandomGender)) ?>"><?= e($translator->get('random.all_niches')) ?></a>
</nav>
<?php endif; ?>
