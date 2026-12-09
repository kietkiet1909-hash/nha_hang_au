(() => {
  'use strict';

  document.querySelectorAll('.inline-status-form select').forEach((select) => {
    select.addEventListener('change', () => {
      select.closest('form')?.querySelector('button[type="submit"]')?.focus();
    });
  });
})();
