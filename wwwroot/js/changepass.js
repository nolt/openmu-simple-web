// Password change form: sends the form to /api/change-password and shows the answer in the visitor's language.
document.getElementById('changePassForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('submitBtn'), btnText = document.getElementById('btnText'),
        btnLoader = document.getElementById('btnLoader'), msgDiv = document.getElementById('message'),
        t = window.t();

    msgDiv.style.display = 'none'; btn.disabled = true;
    btnText.style.display = 'none'; btnLoader.style.display = 'block';

    try {
        const response = await fetch('/api/change-password', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(e.target) });
        const data = await response.json();
        msgDiv.style.display = 'block'; msgDiv.className = response.ok ? 'success' : 'error';
        // A locked account comes with the minutes left, put into the text in place of {minutes}.
        msgDiv.innerText = (t[data.code] || data.message).replace('{minutes}', data.retryMinutes ?? '');
        if (response.ok) e.target.reset();
    } catch (error) {
        msgDiv.style.display = 'block'; msgDiv.className = 'error'; msgDiv.innerText = t.connError;
    } finally {
        btn.disabled = false;
        btnText.style.display = 'block'; btnLoader.style.display = 'none';
    }
});
