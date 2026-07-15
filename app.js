document.querySelectorAll('[data-confirm]').forEach((button) => {
  button.addEventListener('click', (event) => {
    if (!confirm('Are you sure?')) event.preventDefault();
  });
});

window.addEventListener('load', () => {
  document.body.classList.add('ready');
});

const root = document.documentElement;
const savedTheme = localStorage.getItem('mcc-theme') || 'light';
root.dataset.theme = savedTheme;

document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
  root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
  localStorage.setItem('mcc-theme', root.dataset.theme);
});

document.querySelectorAll('.stat strong').forEach((item) => {
  const text = item.textContent.trim();
  const number = Number(text.replace(/[^0-9.]/g, ''));
  if (!Number.isFinite(number) || number <= 0) return;
  const prefix = text.match(/^[^0-9]*/)?.[0] || '';
  const suffix = text.match(/[^0-9.]*$/)?.[0] || '';
  const decimals = text.includes('.') ? 2 : 0;
  let start = null;
  const duration = 850;
  const tick = (time) => {
    start ??= time;
    const progress = Math.min((time - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    item.textContent = `${prefix}${(number * eased).toFixed(decimals)}${suffix}`;
    if (progress < 1) requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
});
