function mcFormatTime(timeStr) {
  if (!timeStr) return '';
  const parts = String(timeStr).split(':');
  const h = parseInt(parts[0] || '0', 10);
  const m = parseInt(parts[1] || '0', 10);
  const mm = String(m).padStart(2, '0');
  return `${String(h).padStart(2, '0')}:${mm}`;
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
  return block.slots;
}

document.addEventListener('DOMContentLoaded', () => {
  const data = window.mcAvailability || {};

  const pills = Array.from(document.querySelectorAll('[data-mc-session]'));
  const panel = document.querySelector('[data-mc-panel]');
  const panelTitle = document.querySelector('[data-mc-panel-title]');
  const panelSub = document.querySelector('[data-mc-panel-sub]');
  const slotsWrap = document.querySelector('[data-mc-slots]');
  const bookForm = document.getElementById('mcBookForm');
  const scheduleInput = document.getElementById('mcScheduleId');

  function clearSelectionStyles() {
    pills.forEach((p) => p.classList.remove('selected'));
  }

  function renderSlots(date, session) {
    if (!slotsWrap) return;
    const slots = mcGetSlots(data, date, session);

    if (panelTitle) panelTitle.textContent = `${session} Appointments`;
    if (panelSub) panelSub.textContent = `${date} • ${session === 'AM' ? '09:00 – 11:30' : '13:00 – 15:30'}`;

    slotsWrap.innerHTML = '';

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
      small.textContent = 'Tap to book';

      info.appendChild(strong);
      info.appendChild(small);

      btn.appendChild(info);

      btn.addEventListener('click', () => {
        if (!bookForm || !scheduleInput) return;
        scheduleInput.value = String(id);
        bookForm.submit();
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
});
