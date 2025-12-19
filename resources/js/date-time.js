function mcFormatTime(timeStr) {
  if (!timeStr) return '';
  const parts = String(timeStr).split(':');
  const h = parseInt(parts[0] || '0', 10);
  const m = parseInt(parts[1] || '0', 10);
  const mm = String(m).padStart(2, '0');
  const isPm = h >= 12;
  const hh12 = ((h % 12) || 12);
  return `${hh12}:${mm} ${isPm ? 'PM' : 'AM'}`;
}

function mcFormatRange(start, end) {
  return `${mcFormatTime(start)} - ${mcFormatTime(end)}`;
}

function mcGetSlots(data, date, session) {
  if (!data || !date || !session) return [];
  const day = data[date];
  if (!day) return [];
  const block = day[session];
  if (!block || !Array.isArray(block.slots)) return [];
  const now = new Date();
  return block.slots.filter((slot) => {
    const timeStr = String(slot?.start_time || '');
    const hasSeconds = timeStr.split(':').length >= 3;
    const safeTime = hasSeconds ? timeStr : `${timeStr}:00`;
    const iso = `${String(slot?.date || date)}T${safeTime}`;
    const start = new Date(iso);
    if (Number.isNaN(start.getTime())) return true;
    return start.getTime() > now.getTime();
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const data = window.mcAvailability || {};
  const bookingRoutes = window.mcBookingRoutes || {};

  const todayKey = (() => {
    const d = new Date();
    const yyyy = String(d.getFullYear());
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
  })();

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  const pills = Array.from(document.querySelectorAll('[data-mc-session]'));
  const panel = document.querySelector('[data-mc-panel]');
  const panelTitle = document.querySelector('[data-mc-panel-title]');
  const panelSub = document.querySelector('[data-mc-panel-sub]');
  const slotsWrap = document.querySelector('[data-mc-slots]');

  const flowActions = document.querySelector('[data-mc-flow-actions]');
  const nextBtn = document.querySelector('[data-mc-next]');
  const review = document.querySelector('[data-mc-review]');
  const reviewClose = document.querySelector('[data-mc-review-close]');
  const backBtn = document.querySelector('[data-mc-back]');
  const confirmBtn = document.querySelector('[data-mc-confirm]');
  const elPatient = document.querySelector('[data-mc-patient]');
  const elApptId = document.querySelector('[data-mc-appointment-id]');
  const elDoctor = document.querySelector('[data-mc-doctor]');
  const elReviewDate = document.querySelector('[data-mc-review-date]');
  const elTime = document.querySelector('[data-mc-time]');

  const stepSelectEls = Array.from(document.querySelectorAll('[data-mc-step-select]'));

  let selectedScheduleId = null;
  let previewAppointmentId = null;
  let activeDate = null;
  let activeSession = null;
  let activeSlotCount = null;

  function refreshTodayPills() {
    pills.forEach((pill) => {
      const date = pill.getAttribute('data-mc-date');
      if (!date || date !== todayKey) return;

      const session = pill.getAttribute('data-mc-session');
      if (!session) return;

      const count = mcGetSlots(data, date, session).length;
      const small = pill.querySelector('small');
      if (small) small.textContent = `${count} slots`;

      if (count <= 0) {
        pill.style.display = 'none';
      } else {
        pill.style.display = '';
      }
    });
  }

  function refreshActiveSlotsIfNeeded() {
    if (!activeDate || !activeSession) return;
    if (activeDate !== todayKey) return;
    if (!slotsWrap) return;

    const nextCount = mcGetSlots(data, activeDate, activeSession).length;
    if (activeSlotCount === null) {
      activeSlotCount = nextCount;
      return;
    }

    if (nextCount !== activeSlotCount) {
      renderSlots(activeDate, activeSession);
    }
  }

  function clearSelectionStyles() {
    pills.forEach((p) => p.classList.remove('selected'));
  }

  function setButtonLoading(button, isLoading) {
    if (!button) return;
    button.disabled = isLoading;
    button.setAttribute('aria-busy', isLoading ? 'true' : 'false');
  }

  function openReview() {
    if (!review) return;
    review.classList.remove('hidden');
    review.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function closeReview() {
    if (!review) return;
    review.classList.add('hidden');
  }

  function showSelectStep() {
    stepSelectEls.forEach((el) => el.classList.remove('hidden'));
    closeReview();
  }

  function showReviewStep() {
    stepSelectEls.forEach((el) => el.classList.add('hidden'));
    openReview();
  }

  async function previewBooking() {
    if (!selectedScheduleId || !bookingRoutes.preview) return;
    if (!csrfToken) return;

    setButtonLoading(nextBtn, true);

    try {
      const res = await fetch(bookingRoutes.preview, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ schedule_id: selectedScheduleId }),
      });

      const payload = await res.json().catch(() => ({}));

      if (!res.ok) {
        const msg = payload?.message || 'Unable to preview booking.';
        window.mcShowGlobalToast?.(msg);
        return;
      }

      previewAppointmentId = payload.appointment_id;
      if (elPatient) elPatient.textContent = payload.user_name || '—';
      if (elApptId) elApptId.textContent = payload.appointment_id ? String(payload.appointment_id) : '—';
      if (elDoctor) elDoctor.textContent = payload.doctor_name ? `${payload.doctor_name} (${payload.doctor_specialization || ''})` : '—';
      if (elReviewDate) elReviewDate.textContent = payload.date || '—';
      if (elTime) elTime.textContent = mcFormatRange(payload.start_time, payload.end_time);

      if (confirmBtn) confirmBtn.disabled = !previewAppointmentId;
      showReviewStep();
    } catch (e) {
      window.mcShowGlobalToast?.('Something went wrong. Please try again.');
    } finally {
      setButtonLoading(nextBtn, false);
      if (nextBtn && selectedScheduleId) nextBtn.disabled = false;
    }
  }

  async function confirmBooking() {
    if (!previewAppointmentId || !bookingRoutes.confirm) return;
    if (!csrfToken) return;

    setButtonLoading(confirmBtn, true);

    try {
      const res = await fetch(bookingRoutes.confirm, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ appointment_id: previewAppointmentId }),
      });

      const payload = await res.json().catch(() => ({}));

      if (!res.ok) {
        const msg = payload?.message || 'Unable to confirm booking.';
        window.mcShowGlobalToast?.(msg);
        return;
      }

      const msg = payload?.message || 'Booked successfully';
      window.mcShowGlobalToast?.(msg);

      try {
        window.sessionStorage?.setItem('mc_toast', msg);
      } catch (e) {
        // ignore
      }

      const redirect = payload?.redirect || bookingRoutes.appointments;
      setTimeout(() => {
        window.location.href = redirect;
      }, 1200);
    } catch (e) {
      window.mcShowGlobalToast?.('Something went wrong. Please try again.');
    } finally {
      setButtonLoading(confirmBtn, false);
      if (confirmBtn) confirmBtn.disabled = false;
    }
  }

  function renderSlots(date, session) {
    if (!slotsWrap) return;
    const slots = mcGetSlots(data, date, session);

    activeDate = date;
    activeSession = session;
    activeSlotCount = slots.length;

    if (panelTitle) panelTitle.textContent = `${session} Appointments`;
    if (panelSub) panelSub.textContent = `${date} • ${session === 'AM' ? '9:00 AM – 11:30 AM' : '1:00 PM – 3:30 PM'}`;

    slotsWrap.innerHTML = '';

    selectedScheduleId = null;
    previewAppointmentId = null;
    if (nextBtn) nextBtn.disabled = true;
    if (flowActions) flowActions.classList.add('hidden');
    showSelectStep();

    if (slots.length === 0) {
      slotsWrap.innerHTML = '<div style="grid-column:1/-1; color: rgba(15,23,42,.72); font-size:13px;">No available slots.</div>';
      return;
    }

    slots.forEach((slot) => {
      const id = slot.id;
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mc-radio';
      btn.setAttribute('data-mc-slot-id', String(id));

      const info = document.createElement('div');
      info.style.display = 'grid';
      info.style.gap = '2px';

      const strong = document.createElement('strong');
      strong.textContent = mcFormatRange(slot.start_time, slot.end_time);

      const small = document.createElement('div');
      small.style.fontSize = '12px';
      small.style.color = 'rgba(15,23,42,.72)';
      small.textContent = 'Tap to select';

      info.appendChild(strong);
      info.appendChild(small);

      btn.appendChild(info);

      btn.addEventListener('click', () => {
        Array.from(slotsWrap.querySelectorAll('.mc-radio')).forEach((b) => b.classList.remove('selected'));
        btn.classList.add('selected');
        selectedScheduleId = id;
        previewAppointmentId = null;
        if (nextBtn) nextBtn.disabled = false;
        if (flowActions) flowActions.classList.remove('hidden');
      });

      slotsWrap.appendChild(btn);
    });
  }

  pills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const date = pill.getAttribute('data-mc-date');
      const session = pill.getAttribute('data-mc-session');

      clearSelectionStyles();
      pill.classList.add('selected');

      renderSlots(date, session);
      if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  refreshTodayPills();
  setInterval(() => {
    refreshTodayPills();
    refreshActiveSlotsIfNeeded();
  }, 30000);

  if (nextBtn) nextBtn.addEventListener('click', previewBooking);
  if (confirmBtn) confirmBtn.addEventListener('click', confirmBooking);
  if (reviewClose) reviewClose.addEventListener('click', showSelectStep);
  if (backBtn) backBtn.addEventListener('click', () => {
    showSelectStep();
    if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
