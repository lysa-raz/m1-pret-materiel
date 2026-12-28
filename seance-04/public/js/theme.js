const bouton = document.getElementById('theme-toggle');
const html = document.documentElement;

bouton.addEventListener('click', function () {
  if (html.getAttribute('data-bs-theme') === 'dark') {
    html.setAttribute('data-bs-theme', 'light');
    bouton.textContent = 'Theme sombre';
  } else {
    html.setAttribute('data-bs-theme', 'dark');
    bouton.textContent = 'Theme clair';
  }
});
