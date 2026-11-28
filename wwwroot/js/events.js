// Events page: counts the countdowns down every second, and every minute reloads the list of events
// from this same page (rendered by the server), so the next starts follow the game server.

function formatCountdown(seconds) {
    const d = Math.floor(seconds / 86400);
    const h = Math.floor((seconds % 86400) / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = seconds % 60;
    return (d > 0 ? d + 'd ' : '') +
           String(h).padStart(2, '0') + ':' +
           String(m).padStart(2, '0') + ':' +
           String(s).padStart(2, '0');
}

function updateCountdowns() {
    document.querySelectorAll('.countdown-number').forEach(el => {
        let sec = parseInt(el.getAttribute('data-seconds'));
        if (sec > 0) {
            sec--;
            el.setAttribute('data-seconds', sec);
            el.innerText = formatCountdown(sec);
        }
    });
}

// Takes the event list of a fresh copy of the page; on a failure the current list stays.
async function reloadEvents() {
    try {
        const response = await fetch(location.pathname + location.search, { headers: { 'Accept': 'text/html' } });
        if (!response.ok) return;
        const fresh = new DOMParser().parseFromString(await response.text(), 'text/html').getElementById('eventsContainer');
        if (fresh) document.getElementById('eventsContainer').replaceWith(fresh);
    } catch {
        // Offline for a moment: keep counting down the list shown.
    }
}

setInterval(reloadEvents, 60000);
setInterval(updateCountdowns, 1000);
