let csrfPromise;
async function csrfToken() {
  csrfPromise ||= fetch('../api/csrf_token.php', { credentials: 'same-origin' }).then(async response => {
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Unable to verify this session.');
    return data.token;
  });
  return csrfPromise;
}
async function postForm(url, values) {
  const token = await csrfToken();
  const body = new URLSearchParams(values);
  const response = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': token }, body });
  const data = await response.json();
  if (!response.ok) throw new Error(data.error || 'The request could not be completed.');
  return data;
}
async function getJson(url) {
  const response = await fetch(url, { credentials: 'same-origin' });
  const data = await response.json();
  if (response.status === 401) { location.href = 'Login.html'; throw new Error(data.error || 'Please log in to continue.'); }
  if (!response.ok) throw new Error(data.error || 'Unable to load this information.');
  return data;
}
