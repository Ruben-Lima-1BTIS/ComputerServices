const root = document.documentElement;
const themeToggle = document.querySelector('[data-theme-toggle]');
const themeInput = themeToggle?.querySelector('input[type="checkbox"]');
const themeColor = document.querySelector('meta[name="theme-color"]');

if (themeToggle && themeInput) {
    const updateTheme = (theme) => {
        root.dataset.theme = theme;
        themeInput.checked = theme === 'dark';

        if (themeColor) {
            themeColor.setAttribute('content', theme === 'dark' ? '#222222' : '#FAFAFA');
        }
    };

    updateTheme(root.dataset.theme);

    themeInput.addEventListener('change', () => {
        const nextTheme = themeInput.checked ? 'dark' : 'light';

        localStorage.setItem('verity-theme', nextTheme);
        updateTheme(nextTheme);
    });
}
