(function setupPortalSidebar() {
  const sidebar = document.getElementById('portalSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const toggle = document.getElementById('sidebarToggle');
  if (!sidebar || !overlay || !toggle) return;

  function isMobile() {
    return window.matchMedia('(max-width: 820px)').matches;
  }

  function closeSidebar() {
    document.body.classList.remove('sidebar-mobile-open');
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Ouvrir le menu');
  }

  toggle.addEventListener('click', function () {
    if (!isMobile()) return;

    const isOpen = document.body.classList.toggle('sidebar-mobile-open');
    overlay.classList.toggle('active', isOpen);
    overlay.setAttribute('aria-hidden', String(!isOpen));
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
  });

  overlay.addEventListener('click', closeSidebar);
  sidebar.querySelectorAll('.nav-item').forEach(function (item) {
    item.addEventListener('click', closeSidebar);
  });
  window.addEventListener('resize', function () {
    if (!isMobile()) closeSidebar();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeSidebar();
  });
})();
