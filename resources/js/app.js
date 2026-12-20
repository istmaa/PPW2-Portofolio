document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    // 1. Accessible mobile navigation drawer
    const toggle = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (toggle && drawer) {
        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            drawer.hidden = !open;
            drawer.classList.toggle('is-open', open);
        };

        toggle.addEventListener('click', () => {
            setOpen(toggle.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
                toggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 860 && toggle.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
            }
        });
    }

    // 2. Subtle one-shot scroll reveal respecting prefers-reduced-motion
    const revealItems = document.querySelectorAll('[data-reveal]');
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealItems.length > 0) {
        if (prefersReduced || !('IntersectionObserver' in window)) {
            revealItems.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
            );

            revealItems.forEach((el) => observer.observe(el));
        }
    }

    // 3. Form submission loading state to prevent double submits
    document.querySelectorAll('form[data-loading-text]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (!submitButton || submitButton.disabled) {
                return;
            }
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.textContent = form.getAttribute('data-loading-text');
        });
    });

    // 4. Inline edit row toggle for Admin Experience and Education tables
    document.querySelectorAll('[data-edit-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-edit-toggle');
            const panel = document.getElementById(targetId);
            if (!panel) {
                return;
            }
            const willOpen = panel.hidden;
            panel.hidden = !willOpen;
            document.querySelectorAll(`[data-edit-toggle="${targetId}"]`).forEach((ctrl) => {
                ctrl.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
            if (willOpen) {
                const firstInput = panel.querySelector('input, textarea, select');
                if (firstInput) {
                    firstInput.focus();
                }
            }
        });
    });
});
