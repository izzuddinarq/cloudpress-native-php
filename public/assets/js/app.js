const navToggle = document.querySelector('.nav-toggle');
const mainNav = document.querySelector('.main-nav');

if (navToggle && mainNav) {
  navToggle.addEventListener('click', () => {
    mainNav.classList.toggle('open');
  });
}

const slugSource = document.querySelector('[data-slug-source]');
const slugTarget = document.querySelector('[data-slug-target]');

if (slugSource && slugTarget) {
  slugSource.addEventListener('input', () => {
    if (slugTarget.dataset.locked === 'true') return;
    slugTarget.value = slugSource.value
      .toLowerCase()
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '');
  });

  slugTarget.addEventListener('input', () => {
    slugTarget.dataset.locked = 'true';
  });
}
