document.querySelectorAll('.traffic-nav-discovery').forEach((nav) => {
    const toggle = nav.querySelector('.traffic-nav-toggle');
    const links = nav.querySelector('.traffic-nav-links');
    if (!toggle || !links) return;

    const setOpen = (open) => {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    links.addEventListener('click', (event) => {
        if (event.target.closest('a') && window.matchMedia('(max-width: 700px)').matches) {
            setOpen(false);
        }
    });

    window.matchMedia('(min-width: 701px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
});
