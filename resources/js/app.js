const menuToggle = document.querySelector('.public-menu-toggle');
const publicNavigation = document.querySelector('#public-navigation');

menuToggle?.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

    menuToggle.setAttribute('aria-expanded', String(!isExpanded));
    menuToggle.setAttribute('aria-label', isExpanded ? 'Buka menu navigasi' : 'Tutup menu navigasi');
    publicNavigation?.classList.toggle('is-open', !isExpanded);
});
