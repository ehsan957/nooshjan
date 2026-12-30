import Alpine from 'alpinejs';

// Tracks tab visibility so polling components can pause / resume work.
Alpine.store('page', {
    visible: !document.hidden,
});

document.addEventListener('visibilitychange', () => {
    Alpine.store('page').visible = !document.hidden;
});

// <form data-confirm="مطمئنید؟"> asks before submitting.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        event.stopImmediatePropagation();
    }
});

// Elements with data-submit="selector" submit the form they point at.
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-submit]');
    if (trigger) {
        const target = document.querySelector(trigger.dataset.submit);
        if (target) {
            event.preventDefault();
            target.submit();
        }
    }
});
