const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');

function setMenu(open) {
  nav.classList.toggle('open', open);
  toggle.setAttribute('aria-expanded', String(open));
  toggle.textContent = open ? 'Close' : 'Menu';
}
toggle.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
nav.addEventListener('click', event => { if (event.target.closest('a')) setMenu(false); });
document.addEventListener('keydown', event => { if (event.key === 'Escape') setMenu(false); });

// Preselect the topic when someone enquires from a service or plan.
const topic = document.querySelector('select[name="service"]');
document.querySelectorAll('[data-service]').forEach(link => link.addEventListener('click', () => {
  topic.value = link.dataset.service;
}));

// Carry the coverage location into the enquiry form without reloading the page.
document.getElementById('coverage-form').addEventListener('submit', event => {
  event.preventDefault();
  document.querySelector('.form-card input[name="location"]').value = document.getElementById('area').value;
  topic.value = 'Coverage check';
  location.hash = '';
  location.hash = 'contact';
  document.querySelector('.form-card input[name="name"]').focus({ preventScroll: true });
});

// Highlight the service group currently on screen.
const groupNav = document.querySelector('.group-nav');
const groupLinks = [...groupNav.querySelectorAll('a')];
function markGroup() {
  const line = groupNav.getBoundingClientRect().bottom + 120;
  const current = groupLinks.filter(link =>
    document.querySelector(link.hash).getBoundingClientRect().top < line).pop() || groupLinks[0];
  if (current.hasAttribute('aria-current')) return;
  groupLinks.forEach(link => link.removeAttribute('aria-current'));
  current.setAttribute('aria-current', 'true');
  // Keep the active button visible when the row scrolls sideways.
  groupNav.scrollTo({ left: current.offsetLeft - groupLinks[0].offsetLeft });
}
addEventListener('scroll', markGroup, { passive: true });
markGroup();
