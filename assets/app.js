document.querySelectorAll('[data-toggle]').forEach(control => {
  control.addEventListener('change', () => {
    const input = document.getElementById(control.dataset.toggle);
    if (input) input.type = control.checked ? 'text' : 'password';
  });
});
document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  });
});
