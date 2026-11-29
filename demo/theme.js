(function () {
    var key = 'couchcms-demo-theme';
    var theme = 'system';
    try {
        var saved = localStorage.getItem(key);
        if (saved === 'light' || saved === 'dark') theme = saved;
    } catch (error) {
        // The system preference still works when storage is unavailable.
    }

    function applyTheme(value) {
        theme = value;
        if (theme === 'system') {
            document.documentElement.removeAttribute('data-theme');
        } else {
            document.documentElement.setAttribute('data-theme', theme);
        }
        document.querySelectorAll('[data-theme-option]').forEach(function (button) {
            button.setAttribute('aria-pressed', String(button.dataset.themeOption === theme));
        });
        var icon = document.querySelector('.theme-picker summary i');
        if (icon) icon.className = 'fa-solid ' + (theme === 'light' ? 'fa-sun' : theme === 'dark' ? 'fa-moon' : 'fa-circle-half-stroke');
    }

    applyTheme(theme);
    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(theme);
        document.querySelectorAll('[data-theme-option]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyTheme(button.dataset.themeOption);
                try {
                    localStorage.setItem(key, theme);
                } catch (error) {
                    // Keep the selection for this page even if it cannot be saved.
                }
                document.querySelector('.theme-picker').removeAttribute('open');
            });
        });
    });
}());
