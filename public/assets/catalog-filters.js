(() => {
    const mobileQuery = window.matchMedia('(max-width: 700px)');

    document.querySelectorAll('.filters').forEach((form) => {
        const toggle = form.querySelector('.filters-mobile-toggle');
        const content = form.querySelector('.filters-collapsible');
        if (!toggle || !content) return;

        form.classList.add('filters-mobile-ready');

        const setOpen = (open) => {
            form.classList.toggle('filters-mobile-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        const syncViewport = () => {
            if (!mobileQuery.matches) {
                setOpen(true);
                return;
            }
            setOpen(false);
        };

        toggle.addEventListener('click', () => {
            setOpen(!form.classList.contains('filters-mobile-open'));
        });

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', syncViewport);
        } else if (typeof mobileQuery.addListener === 'function') {
            mobileQuery.addListener(syncViewport);
        }

        syncViewport();
    });
})();
