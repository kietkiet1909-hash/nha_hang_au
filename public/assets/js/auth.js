(() => {
  'use strict';

  let messages = {};
  try {
    messages = JSON.parse(document.getElementById('app-translations')?.textContent || '{}');
  } catch (error) {
    console.error('Unable to load validation translations.', error);
  }

  document.querySelectorAll('.password-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const input = button.parentElement?.querySelector('input');
      if (!input) return;
      const visible = input.type === 'text';
      input.type = visible ? 'password' : 'text';
      button.setAttribute('aria-pressed', String(!visible));
      button.setAttribute('aria-label', visible
        ? (messages['auth.show_password'] || 'Show password')
        : (messages['auth.hide_password'] || 'Hide password'));
    });
  });

  document.querySelectorAll('form').forEach((form) => {
    const password = form.querySelector('input[name="password"]');
    const confirmation = form.querySelector('input[name="password_confirmation"]');
    if (!password || !confirmation) return;

    const validate = () => {
      confirmation.setCustomValidity(
        confirmation.value && confirmation.value !== password.value
          ? (messages['auth.password_mismatch'] || 'Passwords do not match.')
          : '',
      );
    };
    password.addEventListener('input', validate);
    confirmation.addEventListener('input', validate);
  });
})();
