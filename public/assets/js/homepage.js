async function bookAppointment() {
  try {
    const response = await fetch('../api/auth_status.php', {credentials:'same-origin'});
    const data = await response.json();
    location.href = data.authenticated ? 'app.html' : 'Login.html';
  } catch { location.href = 'Login.html'; }
}
document.addEventListener('DOMContentLoaded', async () => {
  try {
    const response = await fetch('../api/auth_status.php', {credentials:'same-origin'});
    const data = await response.json();
    if (!data.authenticated) location.href = 'Login.html';
  } catch { location.href = 'Login.html'; }
});
