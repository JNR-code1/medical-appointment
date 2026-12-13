document.addEventListener('DOMContentLoaded', async () => {
  try {
    const response = await fetch('header.html', { credentials: 'same-origin' });
    if (!response.ok) throw new Error('Navigation could not be loaded.');
    const template = document.createElement('template');
    template.innerHTML = (await response.text()).trim();
    document.body.prepend(template.content);
    const page = location.pathname.split('/').pop();
    document.querySelector(`[data-page="${page}"]`)?.setAttribute('aria-current', 'page');
  } catch (error) {
    const status = document.getElementById('page-status');
    if (status) status.textContent = error.message;
  }
});
