const toggle = document.querySelector<HTMLButtonElement>('.nav-toggle');
const nav = document.querySelector<HTMLElement>('#site-nav');

toggle?.addEventListener('click', () => {
  if (!nav || !toggle) return;

  const isOpen = nav.classList.toggle('is-open');
  toggle.setAttribute('aria-expanded', String(isOpen));
});

const tableWrap = document.querySelector<HTMLElement>('.cmp-table-wrap');
const scrollGuide = document.querySelector<HTMLElement>('.scroll-guide-banner');

tableWrap?.addEventListener('scroll', () => {
  if (!scrollGuide) return;
  const hasScrolled = tableWrap.scrollLeft > 16;
  scrollGuide.classList.toggle('is-hidden', hasScrolled);
});

document.querySelectorAll<HTMLAnchorElement>('[data-plan-cta]').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    const planName = link.dataset.planCta ?? 'プラン';
    window.alert(`${planName}の詳細を確認します`);
  });
});
