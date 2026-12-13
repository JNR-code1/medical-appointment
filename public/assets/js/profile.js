document.addEventListener('DOMContentLoaded', async () => {
  const status = document.getElementById('profile-status');
  try {
    const data = await getJson('../api/get_profile.php');
    document.getElementById('full-name').textContent = data.user.full_name;
    document.getElementById('email').textContent = data.user.email;
    document.getElementById('contact').textContent = data.user.contact;
    document.getElementById('profile-img').src = data.user.profile_pic;
  } catch (error) {
    status.textContent = error.message;
    if (error.message.toLowerCase().includes('log in')) setTimeout(() => location.href = 'Login.html', 1000);
  }
  document.getElementById('profile-upload').addEventListener('change', async event => {
    const file = event.target.files[0];
    if (!file) return;
    try {
      const token = await csrfToken(), formData = new FormData();
      formData.append('profile_pic', file);
      const response = await fetch('../api/upload_profile.php', {method:'POST', credentials:'same-origin', headers:{'X-CSRF-Token':token}, body:formData});
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'Image upload failed.');
      document.getElementById('profile-img').src = result.filepath;
      status.textContent = 'Profile picture updated.';
    } catch (error) { status.textContent = error.message; }
  });
  document.getElementById('logout-btn').addEventListener('click', async () => {
    try { await postForm('../api/logout.php', {}); location.href = 'Login.html'; }
    catch (error) { status.textContent = error.message; }
  });
});
