'use strict';
document.querySelectorAll('form[data-delete]').forEach(form => {
  form.addEventListener('submit', event => {
    if (!window.confirm('Excluir este chamado definitivamente?')) event.preventDefault();
  });
});
