(() => {
    const randomNav = document.querySelector('[data-random-nav]');
    if (randomNav) {
        const navToggle = randomNav.querySelector('.random-nav-toggle');
        const navLinks = randomNav.querySelector('.topbar-actions');
        if (navToggle && navLinks) {
            randomNav.classList.add('is-collapsible');
            const setNavOpen = (open) => {
                randomNav.classList.toggle('is-open', open);
                navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };
            navToggle.addEventListener('click', () => setNavOpen(navToggle.getAttribute('aria-expanded') !== 'true'));
            navLinks.addEventListener('click', (event) => {
                if (event.target.closest('a') && window.matchMedia('(max-width: 720px)').matches) setNavOpen(false);
            });
            window.matchMedia('(min-width: 721px)').addEventListener('change', (event) => {
                if (event.matches) setNavOpen(false);
            });
        }
    }

    const app = document.querySelector('[data-random-cam]');
    if (!app) return;

    const stage = app.querySelector('[data-random-stage]');
    const status = app.querySelector('[data-random-status]');
    const nextButton = app.querySelector('[data-random-next]');
    const issueButton = app.querySelector('[data-random-issue]');
    const genderButtons = [...app.querySelectorAll('[data-random-gender]')];
    const endpoint = app.dataset.nextUrl;
    let busy = false;
    let currentGender = app.dataset.gender || '';
    let shownAt = performance.now();
    let currentId = Number(app.dataset.performerId || 0);
    let automaticFailures = 0;
    const ageLabel = app.dataset.ageLabel || 'Age';
    const countryLabel = app.dataset.countryLabel || 'Country';
    const providerLabel = app.dataset.providerLabel || 'Provider';

    const esc = (value) => String(value ?? '').replace(/[&<>'"]/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]));

    const playerMarkup = (data) => {
        const p = data.player;
        if (p.mode === 'hls') {
            const preview = `<img class="player-preview" src="${esc(data.preview_url)}" alt="${esc(data.name)}" referrerpolicy="no-referrer">`;
            return `<div class="random-player random-hls-player" data-random-hls-player>${preview}<video class="player-frame" data-random-hls-video data-src="${esc(p.url)}" title="${esc(data.name)}" controls muted autoplay playsinline></video></div>`;
        }

        // For iframe/widget providers we deliberately do not use live-player.js.
        // Cross-origin embeds do not expose a reliable "video is playing" signal to
        // the parent page. Rendering src directly avoids false failure overlays.
        const sandbox = p.sandbox ? `sandbox="allow-scripts${p.sandbox_same_origin ? ' allow-same-origin' : ''} allow-forms allow-popups allow-popups-to-escape-sandbox"` : '';
        return `<div class="random-player random-iframe-player"><iframe class="player-frame" src="${esc(p.url)}" title="${esc(data.name)}" allow="autoplay; fullscreen" referrerpolicy="strict-origin-when-cross-origin" scrolling="no" ${sandbox}></iframe></div>`;
    };

    const destroyPlayer = (root) => {
        root?.querySelectorAll?.('[data-random-hls-player]').forEach((player) => {
            if (player._randomHls) {
                try { player._randomHls.destroy(); } catch (_) {}
                player._randomHls = null;
            }
            const video = player.querySelector('[data-random-hls-video]');
            if (video) {
                try { video.pause(); } catch (_) {}
                video.removeAttribute('src');
                video.load();
            }
        });
        root?.querySelectorAll?.('iframe.player-frame').forEach((frame) => frame.removeAttribute('src'));
    };

    const initHls = (root) => {
        root?.querySelectorAll?.('[data-random-hls-player]').forEach((player) => {
            if (player.dataset.randomHlsInitialized === '1') return;
            player.dataset.randomHlsInitialized = '1';
            const video = player.querySelector('[data-random-hls-video]');
            const source = video?.dataset.src || '';
            if (!video || !source) return;
            const preview = player.querySelector('.player-preview');
            const reveal = () => { if (preview) preview.style.display = 'none'; };
            video.addEventListener('playing', reveal, {once:true});
            video.addEventListener('loadeddata', reveal, {once:true});
            const play = () => {
                const promise = video.play();
                if (promise && typeof promise.catch === 'function') promise.catch(() => {});
            };
            if (window.Hls && window.Hls.isSupported()) {
                const hls = new window.Hls({enableWorker:true, lowLatencyMode:true});
                player._randomHls = hls;
                hls.on(window.Hls.Events.MANIFEST_PARSED, play);
                // Do not interrupt Random; only notify the optional adblock warning on fatal HLS errors.
                hls.on(window.Hls.Events.ERROR, (_event, data) => {
                    if (data && data.fatal) window.dispatchEvent(new Event('lcf-random-player-failed'));
                });
                hls.loadSource(source);
                hls.attachMedia(video);
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = source;
                video.addEventListener('loadedmetadata', play, {once:true});
            }
        });
    };

    const setBusy = (value) => {
        busy = value;
        if (!nextButton) return;
        nextButton.setAttribute('aria-disabled', value ? 'true' : 'false');
        nextButton.classList.toggle('is-disabled', value);
    };

    const render = (data) => {
        destroyPlayer(stage);
        const host = stage.querySelector('[data-random-player-host]');
        if (!host) throw new Error('PLAYER_HOST_MISSING');
        host.innerHTML = playerMarkup(data);
        initHls(stage);

        const meta = stage.querySelector('[data-random-meta]');
        let html = data.show_name ? `<h2>${esc(data.name)}</h2>` : '';
        const facts = [];
        if (data.show_age && data.age) facts.push(`<strong>${esc(ageLabel)}:</strong> ${esc(data.age)}`);
        if (data.show_country && data.country) facts.push(`<strong>${esc(countryLabel)}:</strong> ${esc(data.country)}`);
        if (data.show_provider && data.provider_label) facts.push(`<strong>${esc(providerLabel)}:</strong> ${esc(data.provider_label)}`);
        if (facts.length) html += `<div class="random-facts">${facts.map(v=>`<span>${v}</span>`).join('')}</div>`;
        if (data.show_tags && data.tags?.length) html += `<div class="random-tags">${data.tags.slice(0,5).map(v=>`<span>#${esc(v)}</span>`).join('')}</div>`;
        if (meta) meta.innerHTML = html;

        const join = stage.querySelector('[data-random-join]');
        if (join) join.href = data.join_url;
        currentId = Number(data.id || 0);
        shownAt = performance.now();
    };

    const fetchWithTimeout = async (url, timeoutMs = 10000) => {
        const controller = new AbortController();
        const timer = window.setTimeout(() => controller.abort(), timeoutMs);
        try {
            return await fetch(url, {
                headers: {'Accept':'application/json'},
                cache:'no-store',
                credentials:'same-origin',
                signal: controller.signal,
            });
        } finally {
            window.clearTimeout(timer);
        }
    };

    const next = async (reason='next', fallbackUrl='') => {
        if (busy) return false;
        setBusy(true);
        if (status) status.textContent = '';

        try {
            const qs = new URLSearchParams({
                gender: currentGender,
                niche: app.dataset.niche || '',
                reason,
                elapsed_ms: String(Math.max(0, Math.round(performance.now()-shownAt))),
                current_id: String(currentId || 0),
            });
            const url = endpoint + (endpoint.includes('?') ? '&' : '?') + qs.toString();
            const response = await fetchWithTimeout(url);
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) throw new Error('INVALID_RESPONSE');
            const payload = await response.json();
            if (!response.ok || !payload.ok) throw new Error(payload.code || 'TEMPORARY_ERROR');
            render(payload.performer);
            automaticFailures = 0;
            if (status) status.textContent = '';
            return true;
        } catch (error) {
            // AJAX is an enhancement. If it fails, fall back silently to a
            // normal request instead of flashing a misleading error message first.
            if (fallbackUrl) {
                if (status) status.textContent = '';
                window.location.assign(fallbackUrl);
                return false;
            }
            if (status) {
                status.textContent = error.message === 'NO_ELIGIBLE_PERFORMER'
                    ? app.dataset.emptyLabel
                    : app.dataset.errorLabel;
            }
            return false;
        } finally {
            setBusy(false);
        }
    };

    initHls(stage);

    nextButton?.addEventListener('click', (event) => {
        if (busy) {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        next('button', nextButton.href);
    });

    issueButton?.addEventListener('click', (event) => {
        if (busy) {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        next('stream_issue', issueButton.href);
    });

    genderButtons.forEach((button) => button.addEventListener('click', (event) => {
        if (busy) { event.preventDefault(); return; }
        if (button.dataset.randomGender === currentGender) { event.preventDefault(); return; }
        event.preventDefault();
        currentGender = button.dataset.randomGender || '';
        genderButtons.forEach((b) => b.classList.toggle('active', b === button));
        const fallbackUrl = button.href || '';
        next('gender_change', fallbackUrl);
    }));

    if (app.dataset.swipe === '1') {
        const swipeSurface = app.querySelector('[data-random-swipe-capture]') || stage;
        let startX = 0, startY = 0, tracking = false;
        const beginSwipe = (x, y) => { startX = x; startY = y; tracking = true; };
        const endSwipe = (x, y) => {
            if (!tracking) return;
            tracking = false;
            const dx = x - startX, dy = y - startY;
            if (dx < -55 && Math.abs(dx) > Math.abs(dy) * 1.25) {
                next('swipe', nextButton?.href || '');
            }
        };
        swipeSurface.addEventListener('touchstart', (event) => {
            const t = event.touches[0];
            if (t) beginSwipe(t.clientX, t.clientY);
        }, {passive:true});
        swipeSurface.addEventListener('touchend', (event) => {
            const t = event.changedTouches[0];
            if (t) endSwipe(t.clientX, t.clientY);
        }, {passive:true});
        swipeSurface.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch') beginSwipe(event.clientX, event.clientY);
        }, {passive:true});
        swipeSurface.addEventListener('pointerup', (event) => {
            if (event.pointerType === 'touch') endSwipe(event.clientX, event.clientY);
        }, {passive:true});
    }
})();
