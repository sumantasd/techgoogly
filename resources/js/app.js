import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.tgAnimateCounters = function () {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-count-to]').forEach((el) => {
        const target = parseFloat(el.getAttribute('data-count-to'));
        if (Number.isNaN(target)) return;
        const prefix = el.getAttribute('data-count-prefix') || '';
        const suffix = el.getAttribute('data-count-suffix') || '';
        const isInt = Number.isInteger(target);

        if (prefersReduced || target === 0) {
            el.textContent = prefix + (isInt ? Math.round(target).toLocaleString() : target.toLocaleString()) + suffix;
            return;
        }

        const duration = 450;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const val = target * eased;
            el.textContent = prefix + (isInt ? Math.round(val).toLocaleString() : val.toFixed(1)) + suffix;
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    window.tgAnimateCounters();
});

Alpine.start();
