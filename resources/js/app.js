const themeKey = 'gpf-ipims-theme';
const validThemes = ['navy', 'royal', 'emerald', 'burgundy', 'slate'];

const applyTheme = (theme) => {
    const selectedTheme = validThemes.includes(theme) ? theme : 'navy';
    document.documentElement.dataset.theme = selectedTheme;

    const selector = document.querySelector('[data-theme-selector]');
    if (selector) {
        selector.value = selectedTheme;
    }
};

applyTheme(localStorage.getItem(themeKey));

document.addEventListener('change', (event) => {
    const selector = event.target.closest('[data-theme-selector]');
    if (!selector) {
        return;
    }

    localStorage.setItem(themeKey, selector.value);
    applyTheme(selector.value);
    document.body.classList.remove('theme-changing');
    void document.body.offsetWidth;
    document.body.classList.add('theme-changing');
    window.setTimeout(() => document.body.classList.remove('theme-changing'), 420);
});
