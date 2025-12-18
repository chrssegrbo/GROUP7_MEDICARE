function mcShowToast(message) {
  const el = document.getElementById('mcToast');
  if (!el) return;
  el.textContent = message;
  el.classList.add('show');
  window.setTimeout(() => {
    el.classList.remove('show');
  }, 2800);
}

document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('mcCancelModal');
  const modalBackdrop = document.getElementById('mcCancelBackdrop');
  const modalTitle = document.getElementById('mcCancelTitle');
  const form = document.getElementById('mcCancelForm');
  const reasonInput = document.getElementById('mcCancelReason');
  const confirmBtn = document.querySelector('[data-mc-confirm]');

  const tabsRoot = document.querySelector('[data-mc-tabs]');
  const tabs = Array.from(document.querySelectorAll('[data-mc-tab]'));
  const sections = Array.from(document.querySelectorAll('[data-mc-section]'));

  const toastMessage = document.body.getAttribute('data-mc-toast');
  if (toastMessage) mcShowToast(toastMessage);

  function setActiveTab(status) {
    tabs.forEach((t) => {
      const isActive = t.getAttribute('data-mc-tab') === status;
      t.classList.toggle('active', isActive);
    });

    sections.forEach((s) => {
      const isMatch = s.getAttribute('data-mc-section') === status;
      s.classList.toggle('mc-hidden', !isMatch);
    });
  }

  if (tabs.length && sections.length) {
    const defaultStatus = tabsRoot?.getAttribute('data-mc-default') || tabs[0].getAttribute('data-mc-tab');
    setActiveTab(defaultStatus);

    tabs.forEach((t) => {
      t.addEventListener('click', () => {
        const status = t.getAttribute('data-mc-tab');
        if (!status) return;
        setActiveTab(status);
      });
    });
  }

  function openModal({ action, title }) {
    if (!modal || !form) return;
    form.action = action;
    if (reasonInput) reasonInput.value = '';
    document.querySelectorAll('[data-mc-reason]')?.forEach((b) => b.classList.remove('selected'));
    if (modalTitle) modalTitle.textContent = title;
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (modalBackdrop) {
    modalBackdrop.addEventListener('click', closeModal);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  document.querySelectorAll('[data-mc-cancel]')?.forEach((btn) => {
    btn.addEventListener('click', () => {
      const action = btn.getAttribute('data-mc-action');
      const doctor = btn.getAttribute('data-mc-doctor') || 'this booking';
      if (!action) return;
      openModal({
        action,
        title: `Cancel booking for ${doctor}?`,
      });
    });
  });

  document.querySelectorAll('[data-mc-reason]')?.forEach((btn) => {
    btn.addEventListener('click', () => {
      const reason = btn.getAttribute('data-mc-reason') || '';
      if (reasonInput) reasonInput.value = reason;
      document.querySelectorAll('[data-mc-reason]')?.forEach((b) => b.classList.remove('selected'));
      btn.classList.add('selected');
    });
  });

  if (confirmBtn) {
    confirmBtn.addEventListener('click', () => {
      const reason = reasonInput ? reasonInput.value : '';
      if (!reason) {
        document.querySelectorAll('[data-mc-reason]')?.forEach((b) => b.classList.remove('selected'));
        return;
      }
      if (form) form.submit();
    });
  }

  document.querySelectorAll('[data-mc-close-modal]')?.forEach((btn) => {
    btn.addEventListener('click', closeModal);
  });
});
