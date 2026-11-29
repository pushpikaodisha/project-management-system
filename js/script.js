document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-confirm-delete').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm('Are you sure you want to delete this item?')) {
        event.preventDefault();
      }
    });
  });
});
