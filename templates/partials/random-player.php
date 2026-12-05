<?php if ($randomPlayerMode === 'hls'): ?>
<!-- Random Cam intentionally performs no playback-health check. HLS is attached
     directly and any provider/feed failure is left to the user-facing Next / Cam not working flow. -->
<div class="random-player random-hls-player" data-random-hls-player>
<img class="player-preview" src="<?= e($randomPreviewUrl) ?>" alt="<?= e($randomPerformer['display_name']) ?>" referrerpolicy="no-referrer">
<video class="player-frame" data-random-hls-video data-src="<?= e($randomPlayerUrl) ?>" title="<?= e($randomPerformer['display_name']) ?>" controls muted autoplay playsinline></video>
</div>
<?php else: ?>
<!-- Cross-origin embeds are rendered directly. LCF deliberately does not try to
     infer whether a third-party video inside the frame is playing. -->
<?php $randomSandboxAttr = $randomPlayerSandbox
    ? 'sandbox="allow-scripts' . (!empty($randomPlayerSandboxSameOrigin) ? ' allow-same-origin' : '') . ' allow-forms allow-popups allow-popups-to-escape-sandbox"'
    : ''; ?>
<div class="random-player random-iframe-player">
<iframe class="player-frame" src="<?= e($randomPlayerUrl) ?>" title="<?= e($randomPerformer['display_name']) ?>" allow="autoplay; fullscreen" referrerpolicy="strict-origin-when-cross-origin" scrolling="no" <?= $randomSandboxAttr ?>></iframe>
</div>
<?php endif; ?>
