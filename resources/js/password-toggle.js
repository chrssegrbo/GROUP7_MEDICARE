const eyeOpen = `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12C4.8 7.2 8.1 5 12 5C15.9 5 19.2 7.2 22 12C19.2 16.8 15.9 19 12 19C8.1 19 4.8 16.8 2 12Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 15.5C13.9 15.5 15.5 13.9 15.5 12C15.5 10.1 13.9 8.5 12 8.5C10.1 8.5 8.5 10.1 8.5 12C8.5 13.9 10.1 15.5 12 15.5Z" stroke="currentColor" stroke-width="2"/></svg>`;
const eyeClosed = `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6L21 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M2 12C4.8 7.2 8.1 5 12 5C15.9 5 19.2 7.2 22 12C20.9 13.9 19.7 15.3 18.3 16.3" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9.5 7.7C10.3 7.4 11.1 7.2 12 7.2C14.6 7.2 16.8 9.4 16.8 12C16.8 12.6 16.7 13.2 16.5 13.8" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M7.2 10.2C7 10.8 6.9 11.4 6.9 12C6.9 14.6 9.1 16.8 11.7 16.8C12.6 16.8 13.4 16.6 14.1 16.3" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>`;

function setIcon(button, isVisible) {
  button.innerHTML = isVisible ? eyeOpen : eyeClosed;
  button.setAttribute('aria-pressed', String(isVisible));
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-password-toggle]')
    .forEach((btn) => {
      const selector = btn.getAttribute('data-password-toggle');
      if (!selector) return;

      const input = document.querySelector(selector);
      if (!(input instanceof HTMLInputElement)) return;

      setIcon(btn, input.type === 'text');

      btn.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        setIcon(btn, input.type === 'text');
        input.focus();
      });
    });
});
