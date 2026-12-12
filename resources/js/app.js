/**
 * Small progressive enhancements; pages work without JavaScript.
 */
const themeQuery = window.matchMedia('(prefers-color-scheme: dark)');

function storedTheme() {
    return localStorage.getItem('theme') || 'system';
}

function applyTheme() {
    const theme = storedTheme();
    const isDark = theme === 'dark' || (theme === 'system' && themeQuery.matches);

    document.documentElement.classList.toggle('dark', isDark);
    document.querySelectorAll('[data-theme-option]').forEach((button) => {
        button.setAttribute('aria-pressed', String(button.dataset.themeOption === theme));
    });
}

themeQuery.addEventListener('change', applyTheme);
applyTheme();

document.addEventListener('click', (event) => {
    const themeButton = event.target.closest('[data-theme-option]');

    if (themeButton) {
        localStorage.setItem('theme', themeButton.dataset.themeOption);
        applyTheme();

        return;
    }

    const copyButton = event.target.closest('[data-copy]');

    if (!copyButton) {
        return;
    }

    navigator.clipboard.writeText(copyButton.dataset.copy).then(() => {
        const original = copyButton.textContent;
        copyButton.textContent = copyButton.dataset.copied || 'Copied ✓';
        setTimeout(() => (copyButton.textContent = original), 1500);
    });
});

document.querySelectorAll('[data-auto-refresh]').forEach((element) => {
    const seconds = Number(element.dataset.autoRefresh) || 15;
    setTimeout(() => window.location.reload(), seconds * 1000);
});
