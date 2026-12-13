document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('booking-form');
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const status = document.getElementById('form-status');
    if (!form.reportValidity()) return;
    try {
      const result = await postForm('../api/app_db.php', Object.fromEntries(new FormData(form).entries()));
      location.href = result.redirect;
    } catch (error) { status.textContent = error.message; }
  });
});
