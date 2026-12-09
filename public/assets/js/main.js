(() => {
  'use strict';

  const body = document.body;
  const dictionaryNode = document.getElementById('app-translations');
  let messages = {};

  try {
    messages = JSON.parse(dictionaryNode?.textContent || '{}');
  } catch (error) {
    console.error('Unable to load interface translations.', error);
  }

  const menuButton = document.querySelector('.menu-toggle');
  const navigation = document.getElementById('primary-nav');
  menuButton?.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    navigation?.classList.toggle('is-open', !expanded);
  });
  document.addEventListener('click', (event) => {
    if (!navigation?.classList.contains('is-open') || navigation.contains(event.target) || menuButton?.contains(event.target)) return;
    navigation.classList.remove('is-open');
    menuButton?.setAttribute('aria-expanded', 'false');
  });

  document.getElementById('language-select')?.addEventListener('change', (event) => {
    const destination = event.currentTarget.value;
    if (destination) window.location.assign(destination);
  });

  document.querySelector('.flash-close')?.addEventListener('click', (event) => {
    event.currentTarget.closest('.flash')?.remove();
  });

  document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(messages['js.confirm_delete'] || 'Confirm deletion?')) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('form[method="post"]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (event.defaultPrevented) return;
      const submit = form.querySelector('button[type="submit"], input[type="submit"]');
      if (!submit || submit.disabled) return;
      submit.disabled = true;
      submit.setAttribute('aria-live', 'polite');
      submit.textContent = messages['common.processing'] || 'Processing…';
      form.setAttribute('aria-busy', 'true');
    });
  });

  const locale = { vi: 'vi-VN', en: 'en-US', ja: 'ja-JP' }[body.dataset.locale] || 'vi-VN';
  document.querySelectorAll('[data-money]').forEach((node) => {
    const amount = Number(node.dataset.money);
    if (Number.isFinite(amount)) {
      node.textContent = new Intl.NumberFormat(locale, {
        style: 'currency',
        currency: 'VND',
        maximumFractionDigits: 0,
      }).format(amount);
    }
  });

  document.querySelectorAll('input[type="date"]').forEach((input) => {
    if (input.value) {
      const date = new Date(`${input.value}T00:00:00`);
      input.setAttribute('aria-label', new Intl.DateTimeFormat(locale, { dateStyle: 'long' }).format(date));
    }
  });
})();
