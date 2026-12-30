// Mobile site menu and admin sidebar share the same toggle behaviour.
document.querySelectorAll('[data-toggle]').forEach((opener) => {
    const target = document.getElementById(opener.dataset.toggle);
    if (!target) return;

    const toggle = (open) => {
        target.classList.toggle('hidden', !open);
        opener.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('overflow-hidden', open && target.hasAttribute('aria-modal'));
    };

    opener.addEventListener('click', () => toggle(target.classList.contains('hidden')));
    target.querySelectorAll('[data-close]').forEach((el) => el.addEventListener('click', () => toggle(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !target.classList.contains('hidden')) toggle(false);
    });
});

// Confirmation for destructive admin actions.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
});
