// Theme toggle: flip between dark and light, persist choice in localStorage.
// The initial theme is applied inline in <head> before paint to avoid FOUC.
document.addEventListener('click', function (event) {
    const toggle = event.target.closest('[data-theme-toggle]');
    if (!toggle) {
        return;
    }
    const current = document.documentElement.getAttribute('data-bs-theme') || 'dark';
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-bs-theme', next);
    try {
        localStorage.setItem('tabstock-theme', next);
    } catch (e) {
        /* localStorage blocked — choice will not persist */
    }
});

// Copy-to-clipboard helper. Attach data-copy-target="#selector" to any button
// to copy the textContent of the matched element to the clipboard.
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-copy-target]');
    if (!button) {
        return;
    }
    const target = document.querySelector(button.dataset.copyTarget);
    if (!target) {
        return;
    }

    const text = target.innerText;
    const restore = function (label) {
        const original = button.dataset.originalLabel || button.textContent;
        button.dataset.originalLabel = original;
        button.textContent = label;
        button.disabled = true;
        setTimeout(function () {
            button.textContent = original;
            button.disabled = false;
        }, 1500);
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text)
            .then(function () { restore('Zkopírováno!'); })
            .catch(function () { restore('Kopírování selhalo'); });
        return;
    }

    // Fallback for older browsers / non-HTTPS contexts: legacy execCommand.
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'absolute';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    document.body.removeChild(ta);
    restore(ok ? 'Zkopírováno!' : 'Kopírování selhalo');
});
