import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// One install path for the public site and the staff panel. Private documents,
// APIs, and form submissions are intentionally not handled by the service worker.
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {});
    }, { once: true });
}

(function setupPwaInstall() {
    const buttons = Array.from(document.querySelectorAll('[data-pwa-install]'));
    if (!buttons.length) return;

    const help = document.querySelector('[data-pwa-help]');
    const ios = /iphone|ipad|ipod/i.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const standalone = window.matchMedia('(display-mode: standalone)').matches
        || window.navigator.standalone === true;
    let installPrompt = null;

    function showButtons(label) {
        buttons.forEach(function (button) {
            button.hidden = false;
            button.disabled = false;
            button.setAttribute('aria-label', label);
            button.querySelectorAll('[data-pwa-install-label]').forEach(function (node) {
                node.textContent = label;
            });
        });
    }

    function hideButtons() {
        buttons.forEach(function (button) { button.hidden = true; });
    }

    function showHelp() {
        if (help && typeof help.showModal === 'function') {
            help.showModal();
        }
    }

    if (standalone) {
        hideButtons();
        return;
    }

    if (ios) {
        showButtons('Cara install');
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        installPrompt = event;
        showButtons('Install app');
    });

    window.addEventListener('appinstalled', function () {
        installPrompt = null;
        hideButtons();
    });

    buttons.forEach(function (button) {
        button.addEventListener('click', async function () {
            if (!installPrompt) {
                showHelp();
                return;
            }

            const prompt = installPrompt;
            installPrompt = null;
            buttons.forEach(function (button) { button.disabled = true; });

            try {
                await prompt.prompt();
                await prompt.userChoice;
                hideButtons();
            } catch {
                hideButtons();
            }
        });
    });

    if (help) {
        help.querySelectorAll('[data-pwa-help-close]').forEach(function (button) {
            button.addEventListener('click', function () { help.close(); });
        });
        help.addEventListener('click', function (event) {
            if (event.target === help) help.close();
        });
    }
})();
