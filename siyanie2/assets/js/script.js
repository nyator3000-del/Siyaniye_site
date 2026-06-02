document.addEventListener('DOMContentLoaded', () => {
    const burger = document.getElementById('burgerBtn');
    const menu = document.getElementById('mobileMenu');
    const backdrop = document.getElementById('menuBackdrop');

    const closeMenu = () => {
        document.body.classList.remove('menu-open');
        burger?.setAttribute('aria-expanded', 'false');
        menu?.setAttribute('aria-hidden', 'true');
    };

    burger?.addEventListener('click', () => {
        const opened = document.body.classList.toggle('menu-open');
        burger.setAttribute('aria-expanded', opened ? 'true' : 'false');
        menu?.setAttribute('aria-hidden', opened ? 'false' : 'true');
    });

    backdrop?.addEventListener('click', closeMenu);
    menu?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (event) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});
