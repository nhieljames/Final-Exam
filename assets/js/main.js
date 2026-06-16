/* ============================================================
   assets/js/main.js  –  ESTI CGMS Client-Side Logic
   ============================================================ */

'use strict';

// ── Toast notification ─────────────────────────────────────
function showToast(msg, type = 'success') {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent = (type === 'success' ? '✓ ' : '⚠ ') + msg;
  toast.style.background = type === 'success' ? '#1a4731' : '#ef4444';
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}

// ── Modal helpers ──────────────────────────────────────────
function openModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add('open');
}
function closeModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.remove('open');
}

// Close modal on overlay click
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
  }
});

// ── Live table search ──────────────────────────────────────
function liveSearch(inputId, tbodyId) {
  const input = document.getElementById(inputId);
  const tbody = document.getElementById(tbodyId);
  if (!input || !tbody) return;

  input.addEventListener('input', () => {
    const q = input.value.toLowerCase().trim();
    Array.from(tbody.rows).forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
    updateVisibleCount(tbodyId);
  });
}

function updateVisibleCount(tbodyId) {
  const tbody = document.getElementById(tbodyId);
  if (!tbody) return;
  const visible = Array.from(tbody.rows).filter(r => r.style.display !== 'none').length;
  const info = document.getElementById('pagination-info');
  if (info) info.textContent = `Showing ${visible} result(s)`;
}

// ── Confirm before delete ──────────────────────────────────
function confirmDelete(url, itemName) {
  if (confirm(`Delete "${itemName}"? This cannot be undone.`)) {
    window.location.href = url;
  }
}

// ── AJAX form submit → show toast, close modal, reload ─────
async function submitForm(formId, modalId, successMsg) {
  const form = document.getElementById(formId);
  if (!form) return;

  const data = new FormData(form);

  try {
    const res  = await fetch(form.action, { method: 'POST', body: data });
    const json = await res.json();

    if (json.success) {
      showToast(successMsg || json.message || 'Saved!');
      closeModal(modalId);
      setTimeout(() => location.reload(), 1200);
    } else {
      showToast(json.message || 'Something went wrong.', 'error');
    }
  } catch (err) {
    showToast('Network error – please try again.', 'error');
  }
}

// ── Edit: populate modal fields from table row data attrs ──
function populateEditModal(modalId, data) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  Object.entries(data).forEach(([key, val]) => {
    const el = modal.querySelector(`[name="${key}"]`);
    if (el) el.value = val;
  });
  openModal(modalId);
}

// ── Auto-dismiss flash alerts ──────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  const alert = document.querySelector('.alert');
  if (alert) setTimeout(() => alert.style.opacity = '0', 3500);

  // Initialize live searches present on the page
  liveSearch('search-students',   'tbody-students');
  liveSearch('search-subjects',   'tbody-subjects');
  liveSearch('search-classes',    'tbody-classes');
  liveSearch('search-departments','tbody-departments');
  liveSearch('search-faculty',    'tbody-faculty');
});