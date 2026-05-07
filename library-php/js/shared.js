/* js/shared.js — API helper for PHP backend */

async function apiFetch(endpoint, method = 'GET', body = null) {
    const opts = {
        method,
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' }
    };
    if (body) opts.body = JSON.stringify(body);
    const res  = await fetch(endpoint, opts);
    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Something went wrong.');
    return data;
}

function showAlert(el, message, type = 'error') {
    el.className = `alert alert-${type}`;
    el.textContent = message;
    el.classList.remove('hidden');
    if (type === 'success') setTimeout(() => el.classList.add('hidden'), 3500);
}

function hideAlert(el) { el.classList.add('hidden'); }

function fmtDate(str) {
    if (!str) return '—';
    return new Date(str).toLocaleDateString('en-UG', { day: '2-digit', month: 'short', year: 'numeric' });
}

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

async function requireAuth() {
    try {
        const data = await apiFetch('api/auth/?action=me');
        return data.user;
    } catch {
        window.location.href = 'index.html';
    }
}

async function redirectIfLoggedIn(dest) {
    try {
        await apiFetch('api/auth/?action=me');
        window.location.href = dest;
    } catch { /* not logged in — stay */ }
}

async function doLogout() {
    await apiFetch('api/auth/?action=logout', 'POST');
    window.location.href = 'index.html';
}
