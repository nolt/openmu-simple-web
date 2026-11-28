// Shared script of every page (loaded by the layout before the page's own scripts).
//
// The pages come rendered from the server in the visitor's language; this only adds what has to
// change while the page is open:
//   - window.t(): the texts of the current language (from the #site-texts block of the layout),
//     for the page scripts, e.g. the answers of the forms by their code;
//   - the server status and player count, refreshed every 30 seconds in every element marked with
//     data-status="dot|text" and data-players (one request for both).
(function () {
    const textsBlock = document.getElementById('site-texts');
    const texts = textsBlock ? JSON.parse(textsBlock.textContent) : {};

    window.t = () => texts;
    // The item tooltip of the armory picks its texts by this.
    window.currentLang = () => document.documentElement.lang || 'en';

    // Text from the server or the site config is put into HTML through this, so a name with "<"
    // or a quote stays text and can't become markup.
    window.escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, c =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // Shows the status in the marked elements; the online/offline class is swapped, other classes stay.
    function showStatus(online, playerCount) {
        document.querySelectorAll('[data-status]').forEach(el => {
            el.classList.toggle('online', online);
            el.classList.toggle('offline', !online);
            if (el.dataset.status === 'text') el.textContent = online ? (texts.online || 'Online') : (texts.offline || 'Offline');
        });
        document.querySelectorAll('[data-players]').forEach(el => {
            el.textContent = playerCount != null ? playerCount : '---';
        });
    }

    async function refreshStatus() {
        try {
            const response = await fetch('/api/public/server-status');
            const data = await response.json();
            showStatus(data.online === true, data.playerCount);
        } catch {
            showStatus(false, null);
        }
    }

    // The page already shows the status of its rendering; only later changes are fetched.
    if (document.querySelector('[data-status], [data-players]')) setInterval(refreshStatus, 30000);
})();
