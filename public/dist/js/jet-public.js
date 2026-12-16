(() => {
  'use strict';
  const picker = document.querySelector('.jet-personalize');
  if (picker) {
    const field = picker.querySelector('input');
    const switches = Array.from(picker.querySelectorAll('button'));
    const panels = switches.map(button => document.getElementById(button.getAttribute('aria-controls')));
    const names = document.querySelectorAll('[data-jet-name]');
    const personalize = () => {
      const value = field.value.trim() || field.defaultValue;
      names.forEach(node => { node.textContent = value; });
    };
    const select = active => {
      switches.forEach((button, i) => {
        button.setAttribute('aria-pressed', String(i === active));
        panels[i].hidden = i !== active;
      });
    };
    field.addEventListener('input', personalize);
    switches.forEach((button, i) => button.addEventListener('click', () => select(i)));
    select(0);
    personalize();
    picker.hidden = false;
  }

  // Consent for two optional UI preferences. Never persist preview names or chat text.
  const choice = 'wj:prefs:v1';
  const period = 'wj:period';
  const sidebar = 'wj:expanded';
  const dialog = document.getElementById('jetChoices');
  const cycles = Array.from(document.querySelectorAll('.wj-periods input[name="wj-period"]'));
  function allowed() {
    try { return localStorage.getItem(choice) === 'allow'; }
    catch { return false; }
  }
  function clearOptions() {
    localStorage.removeItem(period);
    localStorage.removeItem(sidebar);
  }
  function rememberCycle() {
    const current = cycles.find(input => input.checked);
    if (current && allowed()) localStorage.setItem(period, current.value);
  }
  try {
    if (allowed()) {
      const last = localStorage.getItem(period);
      const active = cycles.find(input => input.value === last);
      if (active) active.checked = true;
    } else {
      clearOptions();
    }
  } catch { /* Browser storage is unavailable. Use defaults. */ }
  cycles.forEach(input => input.addEventListener('change', () => {
    try { rememberCycle(); } catch { /* The pricing switch works without storage. */ }
  }));

  if (!dialog) return;
  const remember = document.getElementById('jetRemember');
  const error = document.getElementById('jetBlocked');
  const message = document.querySelector('.jet-saved');
  let timer;
  let opener;
  const close = () => {
    if (typeof dialog.close === 'function') dialog.close();
    else dialog.removeAttribute('open');
    opener?.focus();
  };
  document.querySelectorAll('[data-jet-preferences]').forEach(button => {
    button.hidden = false;
    button.addEventListener('click', () => {
      opener = button;
      remember.checked = allowed();
      error.hidden = true;
      if (typeof dialog.showModal === 'function') dialog.showModal();
      else { dialog.setAttribute('open', ''); remember.focus(); }
    });
  });
  dialog.querySelector('.jet-dismiss').addEventListener('click', close);
  dialog.querySelectorAll('[data-choice]').forEach(button => {
    button.addEventListener('click', () => {
      const keep = button.dataset.choice === 'save' && remember.checked;
      try {
        if (!keep) clearOptions();
        localStorage.setItem(choice, keep ? 'allow' : 'essential');
        if (keep) rememberCycle();
      } catch {
        error.hidden = false;
        return;
      }
      close();
      clearTimeout(timer);
      message.hidden = false;
      timer = setTimeout(() => { message.hidden = true; }, 3200);
    });
  });
})();
