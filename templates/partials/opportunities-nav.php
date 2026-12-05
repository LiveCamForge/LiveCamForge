<?php if ($recruitmentEnabled || $webmasterRecruitmentEnabled): ?>
<nav class="traffic-special-nav" aria-label="<?= e($translator->get('traffic.opportunities_navigation')) ?>">
    <div><span class="traffic-special-label"><?= e($translator->get('traffic.opportunities')) ?></span><div class="traffic-special-links">
        <?php if ($recruitmentEnabled): ?><a href="<?= e($siteUrl->path('become-a-model/')) ?>"><?= e($translator->get('recruitment.nav')) ?></a><?php endif; ?>
        <?php if ($webmasterRecruitmentEnabled): ?><a href="<?= e($siteUrl->path('for-webmasters/')) ?>"><?= e($translator->get('webmaster_recruitment.nav')) ?></a><?php endif; ?>
    </div></div>
</nav>
<?php endif; ?>
