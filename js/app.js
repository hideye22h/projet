// Basculer thème clair/sombre avec data-bs-theme sur <html>
(function () {
    const root = document.documentElement;
    const THEME_KEY = 'reclamapp-theme';

    function setTheme(theme) {
        root.setAttribute('data-bs-theme', theme);
        localStorage.setItem(THEME_KEY, theme);
    }

    const stored = localStorage.getItem(THEME_KEY);
    if (stored === 'light' || stored === 'dark') {
        setTheme(stored);
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('#themeToggle');
        if (!btn) return;
        const current = root.getAttribute('data-bs-theme') || 'dark';
        const next = current === 'dark' ? 'light' : 'dark';
        setTheme(next);
        const icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-moon', next === 'dark');
            icon.classList.toggle('fa-sun', next === 'light');
        }
    });
})();


