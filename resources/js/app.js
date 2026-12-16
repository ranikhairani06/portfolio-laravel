

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const flashMessages = document.querySelectorAll(
        '.success-message, .dashboard-alert, .contact-success, [data-flash-message]'
    );

    flashMessages.forEach((el) => {
        el.style.transition = 'opacity 0.3s ease';
        setTimeout(() => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        }, 3000);
    });
});
