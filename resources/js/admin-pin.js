document.addEventListener('DOMContentLoaded', () => {
  const root = document.querySelector('[data-mc-admin-otp]');
  if (!root) return;

  const inputs = Array.from(root.querySelectorAll('input[data-mc-otp]'));
  const hidden = document.querySelector('input[name="pin"][data-mc-admin-pin]');
  const form = root.closest('form');

  function syncHidden() {
    const pin = inputs.map((i) => i.value).join('');
    if (hidden) hidden.value = pin;
    inputs.forEach((i) => i.classList.toggle('filled', !!i.value));
  }

  function focusIndex(idx) {
    const el = inputs[idx];
    if (el) {
      el.focus();
      el.select();
    }
  }

  inputs.forEach((input, idx) => {
    input.addEventListener('input', (e) => {
      const v = String(input.value || '').replace(/\D/g, '').slice(0, 1);
      input.value = v;
      syncHidden();
      if (v && idx < inputs.length - 1) focusIndex(idx + 1);
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !input.value && idx > 0) {
        focusIndex(idx - 1);
      }
      if (e.key === 'ArrowLeft' && idx > 0) focusIndex(idx - 1);
      if (e.key === 'ArrowRight' && idx < inputs.length - 1) focusIndex(idx + 1);
    });

    input.addEventListener('paste', (e) => {
      const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
      const digits = text.replace(/\D/g, '').slice(0, inputs.length);
      if (!digits) return;
      e.preventDefault();
      digits.split('').forEach((d, i) => {
        if (inputs[i]) inputs[i].value = d;
      });
      syncHidden();
      focusIndex(Math.min(digits.length, inputs.length - 1));
    });
  });

  if (form) {
    form.addEventListener('submit', () => {
      syncHidden();
    });
  }

  focusIndex(0);
});
