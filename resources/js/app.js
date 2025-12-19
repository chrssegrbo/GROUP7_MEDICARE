import './bootstrap';

function mcShowGlobalToast(message) {
  const el = document.getElementById('mcGlobalToast');
  if (!el || !message) return;
  el.textContent = message;
  el.classList.remove('hidden');

  clearTimeout(window.__mcToastTimer);
  window.__mcToastTimer = setTimeout(() => {
    el.classList.add('hidden');
  }, 2800);
}

document.addEventListener('DOMContentLoaded', () => {
  const msg = document.body?.getAttribute('data-mc-toast');
  if (msg) mcShowGlobalToast(msg);

  try {
    const nextMsg = window.sessionStorage?.getItem('mc_toast');
    if (nextMsg) {
      window.sessionStorage?.removeItem('mc_toast');
      mcShowGlobalToast(nextMsg);
    }
  } catch (e) {
    // ignore
  }
});

window.mcShowGlobalToast = mcShowGlobalToast;
