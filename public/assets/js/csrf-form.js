document.addEventListener('DOMContentLoaded', async () => {
  const form = document.querySelector('form');
  if (!form) return;
  const submit = form.querySelector('[type="submit"]');
  form.addEventListener('submit', event => {
    if (!form.querySelector('input[name="csrf_token"]')) {
      event.preventDefault();
      const status = document.getElementById('form-error');
      if (status) status.textContent = 'Could not validate this session. Refresh the page and try again.';
    }
  });
  if (submit) submit.disabled = true;
  try {
    const response = await fetch('../api/csrf_token.php', {credentials:'same-origin'});
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Unable to validate this session.');
    const input = document.createElement('input'); input.type='hidden'; input.name='csrf_token'; input.value=result.token; form.append(input);
  } catch (error) {
    const status = document.getElementById('form-error');
    if (status) status.textContent = error.message;
  } finally { if (submit) submit.disabled = false; }
});
