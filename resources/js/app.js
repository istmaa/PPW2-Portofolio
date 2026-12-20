document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (toggle && drawer) {
        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            drawer.hidden = !open;
            drawer.classList.toggle('is-open', open);
        };

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            setOpen(!isOpen);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
                toggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 820 && toggle.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
            }
        });
    }

    // Prevent accidental double submissions and surface a visible loading state.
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

    // Inline toggle for edit panels in Admin Experiences and Educations.
    document.querySelectorAll('[data-edit-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-edit-toggle');
            const panel = document.getElementById(targetId);
            if (!panel) {
                return;
            }
            const willOpen = panel.hidden;
            panel.hidden = !willOpen;
            button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (willOpen) {
                const firstInput = panel.querySelector('input, textarea, select');
                if (firstInput) {
                    firstInput.focus();
                }
            }
        });
    });
});
