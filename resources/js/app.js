window.technoridReady = true;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Menu mobile */
const navToggle = document.querySelector('[data-nav-toggle]');
const navPanel = document.querySelector('[data-nav-panel]');

const setNavOpen = (isOpen) => {
    navToggle.setAttribute('aria-expanded', String(isOpen));
    navPanel.classList.toggle('hidden', !isOpen);
};

if (navToggle && navPanel) {
    navToggle.addEventListener('click', () => setNavOpen(navToggle.getAttribute('aria-expanded') !== 'true'));
    navPanel.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setNavOpen(false)));
}

/* Navigasi mengecil saat di-scroll + progress bar baca */
const siteNav = document.querySelector('[data-site-nav]');
const scrollProgress = document.querySelector('[data-scroll-progress]');
const backToTop = document.querySelector('[data-back-to-top]');

const onScroll = () => {
    const scrolled = window.scrollY;
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;

    siteNav?.toggleAttribute('data-scrolled', scrolled > 24);
    backToTop?.toggleAttribute('data-visible', scrolled > 900);

    if (scrollProgress) {
        scrollProgress.style.transform = `scaleX(${maxScroll > 0 ? scrolled / maxScroll : 0})`;
    }
};

window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

/* Menandai menu aktif sesuai section yang sedang dilihat */
const navLinks = document.querySelectorAll('[data-nav-link]');

if (navLinks.length) {
    const sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                navLinks.forEach((link) => {
                    link.setAttribute('aria-current', String(link.getAttribute('href') === `#${entry.target.id}`));
                });
            });
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );

    navLinks.forEach((link) => {
        const section = document.querySelector(link.getAttribute('href'));

        if (section) {
            sectionObserver.observe(section);
        }
    });
}

/* Animasi muncul saat di-scroll */
const revealElements = document.querySelectorAll('[data-reveal]');

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px' },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
}

/* Tab layanan */
document.querySelectorAll('[data-tabs]').forEach((tabGroup) => {
    const tabs = [...tabGroup.querySelectorAll('[role="tab"]')];
    const panels = [...tabGroup.querySelectorAll('[data-tab-panel]')];

    const activate = (tab) => {
        tabs.forEach((item) => {
            const isActive = item === tab;

            item.setAttribute('aria-selected', String(isActive));
            item.tabIndex = isActive ? 0 : -1;
        });

        panels.forEach((panel) => {
            panel.hidden = panel.id !== tab.getAttribute('aria-controls');
        });
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', (event) => {
            const offset = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[event.key];

            if (offset) {
                event.preventDefault();
                const nextTab = tabs[(index + offset + tabs.length) % tabs.length];

                activate(nextTab);
                nextTab.focus();
            }
        });
    });
});

/* Efek sorot kursor pada kartu */
document.querySelectorAll('.spotlight').forEach((card) => {
    card.addEventListener('pointermove', (event) => {
        const bounds = card.getBoundingClientRect();

        card.style.setProperty('--spot-x', `${event.clientX - bounds.left}px`);
        card.style.setProperty('--spot-y', `${event.clientY - bounds.top}px`);
    });
});
