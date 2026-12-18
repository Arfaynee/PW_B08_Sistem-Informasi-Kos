'use strict';

(() => {
  const menuButton = document.querySelector('#mobile-menu');
  const sidebar = document.querySelector('#sidebar');
  const backdrop = document.querySelector('#sidebar-backdrop');

  const closeSidebar = () => {
    sidebar?.classList.remove('open');
    backdrop?.classList.remove('visible');
    menuButton?.setAttribute('aria-expanded', 'false');
  };

  menuButton?.addEventListener('click', () => {
    const open = sidebar?.classList.toggle('open') ?? false;
    backdrop?.classList.toggle('visible', open);
    menuButton.setAttribute('aria-expanded', String(open));
  });
  backdrop?.addEventListener('click', closeSidebar);

  document.querySelectorAll('.alert-close').forEach(button => {
    button.addEventListener('click', () => button.closest('.alert')?.remove());
  });

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      const message = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
      if (!window.confirm(message)) event.preventDefault();
    });
  });

  // Validasi sisi browser sebagai bantuan pengguna. Validasi utama tetap dilakukan PHP.
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
  });

  // Menjaga tombol submit tidak diklik berulang kali saat request sedang diproses.
  document.querySelectorAll('form[data-disable-submit]').forEach(form => {
    form.addEventListener('submit', () => {
      const button = form.querySelector('button[type="submit"]');
      if (!button) return;
      button.disabled = true;
      button.dataset.originalText = button.textContent;
      button.textContent = 'Memproses…';
    });
  });
})();
