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

  const deleteModal = document.getElementById('mcDeleteModal');
  const deleteBackdrop = document.getElementById('mcDeleteBackdrop');
  const deleteTitle = document.getElementById('mcDeleteTitle');
  const deleteForm = document.getElementById('mcDeleteForm');
  const deleteCloseBtns = Array.from(document.querySelectorAll('[data-mc-delete-close]'));

  const ticketModal = document.getElementById('mcTicketModal');
  const ticketBackdrop = document.getElementById('mcTicketBackdrop');
  const ticketCloseBtns = Array.from(document.querySelectorAll('[data-mc-ticket-close]'));
  const ticketPrintBtn = document.querySelector('[data-mc-ticket-print]');
  const ticketOutId = document.querySelector('[data-mc-ticket-out-id]');
  const ticketOutPatient = document.querySelector('[data-mc-ticket-out-patient]');
  const ticketOutDoctor = document.querySelector('[data-mc-ticket-out-doctor]');
  const ticketOutDate = document.querySelector('[data-mc-ticket-out-date]');
  const ticketOutTime = document.querySelector('[data-mc-ticket-out-time]');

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

  function openDeleteModal({ action, title }) {
    if (!deleteModal || !deleteForm) return;
    deleteForm.action = action;
    if (deleteTitle) deleteTitle.textContent = title;
    deleteModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeDeleteModal() {
    if (!deleteModal) return;
    deleteModal.classList.remove('open');
    document.body.style.overflow = '';
  }

  function openTicketModal(btn) {
    if (!ticketModal) return;

    const id = btn.getAttribute('data-mc-ticket-id') || '—';
    const patient = btn.getAttribute('data-mc-ticket-patient') || '—';
    const doctor = btn.getAttribute('data-mc-ticket-doctor') || '—';
    const date = btn.getAttribute('data-mc-ticket-date') || '—';
    const time = btn.getAttribute('data-mc-ticket-time') || '—';

    if (ticketOutId) ticketOutId.textContent = id;
    if (ticketOutPatient) ticketOutPatient.textContent = patient;
    if (ticketOutDoctor) ticketOutDoctor.textContent = doctor;
    if (ticketOutDate) ticketOutDate.textContent = date;
    if (ticketOutTime) ticketOutTime.textContent = time;

    ticketModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeTicketModal() {
    if (!ticketModal) return;
    ticketModal.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (modalBackdrop) {
    modalBackdrop.addEventListener('click', closeModal);
  }

  if (deleteBackdrop) {
    deleteBackdrop.addEventListener('click', closeDeleteModal);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
      closeDeleteModal();
      closeTicketModal();
    }
  });

  document.querySelectorAll('[data-mc-cancel]')?.forEach((btn) => {
    btn.addEventListener('click', () => {
      const action = btn.getAttribute('data-mc-action');
      const doctor = btn.getAttribute('data-mc-doctor') || 'this booking';
      if (!action) return;
      openModal({
        action,
        title: `Cancel appointment for ${doctor}?`,
      });
    });
  });

  document.querySelectorAll('[data-mc-delete]')?.forEach((btn) => {
    btn.addEventListener('click', () => {
      const formEl = btn.closest('form');
      const action = formEl?.getAttribute('action');
      const doctor = btn.getAttribute('data-mc-doctor') || 'this appointment';
      if (!action) return;
      openDeleteModal({
        action,
        title: `Delete appointment for ${doctor}?`,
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

  deleteCloseBtns.forEach((btn) => {
    btn.addEventListener('click', closeDeleteModal);
  });

  if (ticketBackdrop) {
    ticketBackdrop.addEventListener('click', closeTicketModal);
  }

  ticketCloseBtns.forEach((btn) => {
    btn.addEventListener('click', closeTicketModal);
  });

  document.querySelectorAll('[data-mc-ticket]')?.forEach((btn) => {
    btn.addEventListener('click', () => openTicketModal(btn));
  });

  if (ticketPrintBtn) {
    ticketPrintBtn.addEventListener('click', () => {
      window.print();
    });
  }
});
