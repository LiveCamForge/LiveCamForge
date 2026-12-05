(() => {
    'use strict';
    const notice = document.querySelector('[data-lcf-adblock-warning]');
    if (!notice) return;
    const key = 'lcf-adblock-warning-dismissed';
    let dismissed = false;
    try { dismissed = sessionStorage.getItem(key) === '1'; } catch (_) { /* restricted storage */ }
    if (dismissed) return;

    const bait = document.createElement('div');
    bait.className = 'adsbox ad-banner ad-unit advertisement adsbygoogle';
    bait.setAttribute('aria-hidden', 'true');
    bait.style.cssText = 'position:absolute!important;top:-10000px!important;left:-10000px!important;width:1px!important;height:1px!important;pointer-events:none!important';
    document.body.appendChild(bait);

    const check = () => {
        const styles = window.getComputedStyle(bait);
        const blocked = !bait.isConnected || styles.display === 'none' || styles.visibility === 'hidden' || bait.getBoundingClientRect().height === 0;
        bait.remove();
        if (!blocked) return;
        const show = () => { if (!dismissed) notice.hidden = false; };
        if (notice.dataset.mode === 'playback_error') {
            window.addEventListener('lcf-player-failed', show);
            window.addEventListener('lcf-random-player-failed', show);
        } else {
            show();
        }
    };
    window.setTimeout(check, 250);

    notice.querySelector('[data-lcf-adblock-dismiss]')?.addEventListener('click', () => {
        dismissed = true;
        notice.hidden = true;
        try { sessionStorage.setItem(key, '1'); } catch (_) { /* restricted storage */ }
    });
})();
