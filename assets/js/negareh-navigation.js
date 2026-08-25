(() => {
  'use strict';

  const mobile = window.matchMedia('(max-width: 767px)');
  if (!mobile.matches) return;

  const language = document.documentElement.lang.slice(0, 2);
  const labels = {
    language: language === 'fa' ? 'انتخاب زبان' : language === 'de' ? 'Sprachauswahl' : 'Choose language',
    menuOpen: language === 'fa' ? 'باز کردن منو' : language === 'de' ? 'Menü öffnen' : 'Open menu',
    menuClose: language === 'fa' ? 'بستن منو' : language === 'de' ? 'Menü schließen' : 'Close menu',
    submenuOpen: (name) => language === 'fa' ? `باز کردن زیرمنوی ${name}` : language === 'de' ? `Untermenü ${name} öffnen` : `Open ${name} submenu`,
    submenuClose: (name) => language === 'fa' ? `بستن زیرمنوی ${name}` : language === 'de' ? `Untermenü ${name} schließen` : `Close ${name} submenu`,
  };

  const closeItem = (item, restoreFocus = false) => {
    const toggle = item.querySelector(':scope > .np-submenu-toggle');
    item.classList.remove('np-submenu-open');
    if (!toggle) return;
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', labels.submenuOpen(toggle.dataset.npLabel || ''));
    if (restoreFocus) toggle.focus();
  };

  const setupMenu = (menu) => {
    if (menu.dataset.npAccordion === 'true') return;
    menu.dataset.npAccordion = 'true';

    [...menu.children].forEach((item, index) => {
      const submenu = item.querySelector(':scope > .sub-menu');
      const link = item.querySelector(':scope > a');
      if (!submenu || !link) return;

      const label = link.textContent.trim();
      submenu.id ||= `np-mobile-submenu-${index + 1}`;
      item.classList.add('np-has-submenu');

      const oldToggle = item.querySelector(':scope > .np-submenu-toggle');
      if (oldToggle) oldToggle.remove();

      const toggle = document.createElement('button');
      toggle.type = 'button';
      toggle.className = 'np-submenu-toggle';
      toggle.dataset.npLabel = label;
      toggle.setAttribute('aria-controls', submenu.id);
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', labels.submenuOpen(label));

      toggle.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopImmediatePropagation();
        const willOpen = !item.classList.contains('np-submenu-open');
        [...menu.children].filter((other) => other !== item).forEach((other) => closeItem(other));
        item.classList.toggle('np-submenu-open', willOpen);
        toggle.setAttribute('aria-expanded', String(willOpen));
        toggle.setAttribute('aria-label', willOpen ? labels.submenuClose(label) : labels.submenuOpen(label));
      }, true);

      item.insertBefore(toggle, submenu);
    });

    menu.addEventListener('click', (event) => {
      const link = event.target.closest('li.np-has-submenu > a');
      if (!link || !menu.contains(link)) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      window.location.assign(link.href);
    }, true);

    menu.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      const openItem = menu.querySelector(':scope > .np-submenu-open');
      if (!openItem) return;
      event.preventDefault();
      closeItem(openItem, true);
    });
  };

  const setupLanguages = () => {
    const header = document.querySelector('#header_main .inner-container');
    if (!header || header.querySelector('.np-mobile-languages')) return;
    const links = [...document.querySelectorAll('#avia-menu > .wpml-ls-menu-item > a')];
    if (links.length < 2) return;

    const nav = document.createElement('nav');
    nav.className = 'np-mobile-languages';
    nav.setAttribute('aria-label', labels.language);
    links.slice(0, 2).forEach((link) => {
      const copy = link.cloneNode(true);
      copy.removeAttribute('tabindex');
      copy.querySelectorAll('.avia-bullet,.avia-menu-fx').forEach((node) => node.remove());
      nav.append(copy);
    });
    header.append(nav);
  };

  const enhance = (root = document) => {
    root.querySelectorAll?.('.av-burger-overlay .wpml-ls-menu-item').forEach((item) => item.remove());
    const menu = root.matches?.('#av-burger-menu-ul') ? root : root.querySelector?.('#av-burger-menu-ul');
    if (menu) setupMenu(menu);
  };

  const syncMenuButton = () => {
    const hamburger = document.querySelector('.av-hamburger');
    const button = document.querySelector('.av-burger-menu-main > a');
    if (!hamburger || !button) return;
    const open = hamburger.classList.contains('is-active');
    button.setAttribute('aria-expanded', String(open));
    button.setAttribute('aria-label', open ? labels.menuClose : labels.menuOpen);
  };

  setupLanguages();
  enhance();

  const observer = new MutationObserver((records) => {
    records.forEach((record) => record.addedNodes.forEach((node) => {
      if (node.nodeType === Node.ELEMENT_NODE) enhance(node);
    }));
    syncMenuButton();
  });
  observer.observe(document.body, { childList: true, subtree: true });
  syncMenuButton();
  window.addEventListener('pagehide', () => observer.disconnect(), { once: true });
})();

