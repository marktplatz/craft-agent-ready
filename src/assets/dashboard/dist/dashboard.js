(function () {
  'use strict';

  const root = document.querySelector('[data-ar-dashboard]');
  if (!root) return;

  const csrfTokenName = root.dataset.csrfName;
  const csrfTokenValue = root.dataset.csrfToken;
  const recheckUrl = root.dataset.recheckUrl;
  const toggleUrl = root.dataset.toggleUrl;

  function setRing(score) {
    const ring = root.querySelector('.ar-ring');
    if (!ring) return;
    ring.style.setProperty('--score', String(score));
    const value = ring.querySelector('.ar-ring__value');
    if (value) value.textContent = String(score);
  }

  function rerenderCheck(check) {
    const row = root.querySelector(`[data-ar-check="${check.key}"]`);
    if (!row) return;
    const status = row.querySelector('.ar-check__status');
    status.classList.remove('ar-check__status--ok', 'ar-check__status--disabled', 'ar-check__status--misconfigured');
    status.classList.add(`ar-check__status--${check.status}`);
    status.textContent = check.status === 'ok' ? '✓' : (check.status === 'misconfigured' ? '!' : '·');
    const toggle = row.querySelector('input[type="checkbox"]');
    if (toggle) toggle.checked = check.enabled;
  }

  function applyReport(report) {
    setRing(report.total_score);
    Object.values(report.dimensions).forEach((dim) => {
      dim.checks.forEach(rerenderCheck);
    });
  }

  async function recheck() {
    const res = await fetch(recheckUrl, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': csrfTokenValue },
    });
    if (!res.ok) return;
    const data = await res.json();
    applyReport(data);
    Craft.cp.displayNotice('Re-check complete.');
  }

  async function toggle(feature, enabled) {
    const body = new FormData();
    body.append('feature', feature);
    body.append('enabled', enabled ? '1' : '0');
    body.append(csrfTokenName, csrfTokenValue);
    const res = await fetch(toggleUrl, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body,
    });
    if (!res.ok) {
      Craft.cp.displayError('Could not toggle feature.');
      return;
    }
    const data = await res.json();
    if (data.success) {
      applyReport(data.report);
      Craft.cp.displayNotice(enabled ? 'Feature enabled.' : 'Feature disabled.');
    }
  }

  root.addEventListener('click', (event) => {
    const recheckBtn = event.target.closest('[data-ar-recheck]');
    if (recheckBtn) {
      event.preventDefault();
      recheck();
    }
  });

  root.addEventListener('change', (event) => {
    const checkbox = event.target.closest('input[data-ar-toggle]');
    if (checkbox) {
      toggle(checkbox.dataset.arToggle, checkbox.checked);
    }
  });
})();
