document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(location.search), message = document.getElementById('form-error');
  if (!message) return;
  if (location.pathname.endsWith('Login.html')) {
    if (params.has('error')) message.textContent = 'Email or password is incorrect. Please try again.';
    else if (params.has('registered')) message.textContent = 'Registration complete. You can now sign in.';
  } else {
    const error = params.get('error');
    if (error && location.pathname.endsWith('admin_login.html')) message.textContent = 'Username or password is incorrect.';
    else if (error) message.textContent = error === 'email' ? 'An account already uses that email address.' : 'Please check your name, email, contact number, and password.';
  }
});
