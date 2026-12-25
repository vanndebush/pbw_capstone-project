window.addEventListener('DOMContentLoaded', () => {
  const alertEl = document.querySelector('.alert');

  if (alertEl) {
    setTimeout(() => {
      alertEl.remove();
    }, 3000);
  }
});

document.querySelector('form').addEventListener('submit', e => {
  const usernameInput = document.getElementById('username');
  const passwordInput = document.getElementById('password');
  const username = usernameInput.value.trim();
  const password = passwordInput.value.trim();

  if (username === '') {
    e.preventDefault();
    alert('Username wajib diisi');
    usernameInput.focus();
  } else if (password === '') {
    e.preventDefault();
    alert('Password wajib diisi');
    passwordInput.focus();
  }
});