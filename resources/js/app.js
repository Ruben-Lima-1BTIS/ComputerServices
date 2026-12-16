const root = document.documentElement;
const themeToggle = document.querySelector('[data-theme-toggle]');
const themeColor = document.querySelector('meta[name="theme-color"]');

if (themeToggle) {
    const updateTheme = (theme) => {
        root.dataset.theme = theme;
        themeToggle.setAttribute('aria-pressed', String(theme === 'dark'));

        if (themeColor) {
            themeColor.setAttribute('content', theme === 'dark' ? '#222222' : '#FAFAFA');
        }
    };

    updateTheme(root.dataset.theme);

    themeToggle.addEventListener('click', () => {
        const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';

        localStorage.setItem('verity-theme', nextTheme);
        updateTheme(nextTheme);
    });
}

const languageSwitcher = document.querySelector('[data-language-switcher]');

if (languageSwitcher && languageSwitcher.form) {
    languageSwitcher.addEventListener('change', () => languageSwitcher.form.requestSubmit());
}

const menuToggle = document.querySelector('[data-menu-toggle]');
const navigation = document.querySelector('#site-navigation');

if (menuToggle && navigation) {
    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        menuToggle.setAttribute('aria-expanded', String(!isExpanded));
        navigation.classList.toggle('is-open', !isExpanded);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menuToggle.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
        });
    });
}
