(() => {
    const initPlayer = (player) => {
        if (!player || player.dataset.livePlayerInitialized === '1') return;
        player.dataset.livePlayerInitialized = '1';
    const frame = player.querySelector('[data-player-frame]');
    const primaryVideo = player.querySelector('[data-player-video]');
    const fallbackVideo = player.querySelector('[data-player-fallback-video]');
    const fallback = player.querySelector('[data-player-fallback]');
    const timeout = Number.parseInt(player.dataset.timeout || '8000', 10);
    const fallbackTimeout = Number.parseInt(player.dataset.fallbackTimeout || player.dataset.timeout || '8000', 10);
    const disableTimeout = player.dataset.disableTimeout === '1';

    let state = 'loading';
    let timer = null;
    let hls = null;

    const clearTimer = () => {
        if (timer !== null) window.clearTimeout(timer);
        timer = null;
    };

    const stopVideo = (video) => {
        if (!video) return;
        video.pause();
        video.removeAttribute('src');
        video.load();
    };

    const destroyHls = () => {
        if (!hls) return;
        hls.destroy();
        hls = null;
    };

    const showFinalFallback = () => {
        if (state === 'ready' || state === 'failed') return;
        state = 'failed';
        clearTimer();
        window.removeEventListener('message', handleFrameMessage);
        player.classList.add('player-failed');
        if (frame) frame.removeAttribute('src');
        destroyHls();
        stopVideo(primaryVideo);
        stopVideo(fallbackVideo);
        if (fallback) fallback.hidden = false;
        player.dispatchEvent(new CustomEvent('lcf-player-failed', { bubbles: true }));
    };

    const showPlayer = (activePlayer) => {
        if (state === 'ready' || state === 'failed') return;
        state = 'ready';
        clearTimer();
        window.removeEventListener('message', handleFrameMessage);
        if (frame && activePlayer !== frame) frame.hidden = true;
        if (primaryVideo && activePlayer !== primaryVideo) primaryVideo.hidden = true;
        if (fallbackVideo && activePlayer !== fallbackVideo) fallbackVideo.hidden = true;
        player.classList.add('player-ready');
    };

    const startHls = (video, source, failureHandler) => {
        const beginPlayback = () => {
            const promise = video.play();
            if (promise && typeof promise.catch === 'function') promise.catch(() => {});
        };

        video.addEventListener('loadeddata', () => showPlayer(video), { once: true });
        video.addEventListener('playing', () => showPlayer(video), { once: true });
        video.addEventListener('error', failureHandler, { once: true });

        if (window.Hls && window.Hls.isSupported()) {
            destroyHls();
            hls = new window.Hls({ enableWorker: true, lowLatencyMode: true });
            hls.on(window.Hls.Events.MANIFEST_PARSED, beginPlayback);
            hls.on(window.Hls.Events.ERROR, (_event, data) => {
                if (data?.fatal) failureHandler();
            });
            hls.loadSource(source);
            hls.attachMedia(video);
            return;
        }

        if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = source;
            video.addEventListener('loadedmetadata', beginPlayback, { once: true });
            return;
        }

        failureHandler();
    };

    const startHlsFallback = () => {
        if (state === 'fallback' || state === 'ready' || state === 'failed') return;
        if (!fallbackVideo?.dataset.src) {
            showFinalFallback();
            return;
        }

        state = 'fallback';
        clearTimer();
        window.removeEventListener('message', handleFrameMessage);
        if (frame) {
            frame.removeAttribute('src');
            frame.hidden = true;
        }
        stopVideo(primaryVideo);
        if (primaryVideo) primaryVideo.hidden = true;
        fallbackVideo.hidden = false;
        player.classList.add('player-using-fallback');
        if (!disableTimeout) timer = window.setTimeout(showFinalFallback, Math.max(2000, fallbackTimeout));
        startHls(fallbackVideo, fallbackVideo.dataset.src, showFinalFallback);
    };

    function handleFrameMessage(event) {
        if (!frame || event.source !== frame.contentWindow) return;
        if (event.data?.source === 'livecamforge-player' && event.data.status === 'failed') {
            startHlsFallback();
            return;
        }
        showPlayer(frame);
    }

    if (primaryVideo?.dataset.src) {
        if (!disableTimeout) timer = window.setTimeout(showFinalFallback, Math.max(2000, timeout));
        startHls(primaryVideo, primaryVideo.dataset.src, showFinalFallback);
        return;
    }

    if (!frame?.dataset.src) {
        startHlsFallback();
        return;
    }

    // For iframe-based providers (including our same-origin script wrapper), the
    // browser can prove that the iframe document loaded, but it cannot reliably
    // prove that a third-party video inside it is actually playing. A previous
    // Random Cam implementation waited for provider-specific postMessage events;
    // several valid widgets never emit one, which produced a false failure over
    // every working stream. Treat iframe load as READY. If the provider later shows
    // an offline/black widget, the user can use "Cam not working?" to skip it.
    window.addEventListener('message', handleFrameMessage);
    if (!disableTimeout) timer = window.setTimeout(startHlsFallback, Math.max(2000, timeout));
    frame.addEventListener('load', () => {
        if (state !== 'loading') return;
        player.classList.add('player-loaded');
        showPlayer(frame);
    }, { once: true });
    frame.addEventListener('error', startHlsFallback, { once: true });
    frame.src = frame.dataset.src;

        player._liveCamForgeDestroy = () => {
            clearTimer();
            window.removeEventListener('message', handleFrameMessage);
            if (frame) frame.removeAttribute('src');
            destroyHls();
            stopVideo(primaryVideo);
            stopVideo(fallbackVideo);
            delete player._liveCamForgeDestroy;
            delete player.dataset.livePlayerInitialized;
        };
    };

    const destroy = (root = document) => {
        const players = [];
        if (root.matches?.('[data-live-player]')) players.push(root);
        root.querySelectorAll?.('[data-live-player]').forEach((player) => players.push(player));
        players.forEach((player) => {
            if (typeof player._liveCamForgeDestroy === 'function') player._liveCamForgeDestroy();
            else {
                const frame = player.querySelector('[data-player-frame]');
                if (frame) frame.removeAttribute('src');
                player.querySelectorAll('video').forEach((video) => { video.pause(); video.removeAttribute('src'); video.load(); });
            }
        });
    };

    const init = (root = document) => {
        if (root.matches?.('[data-live-player]')) initPlayer(root);
        root.querySelectorAll?.('[data-live-player]').forEach(initPlayer);
    };

    window.LiveCamForgePlayer = { init, destroy };
    init(document);
})();
