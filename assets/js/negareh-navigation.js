/*
 * Mobile navigation behaviour for the header rendered by inc/mobile-header.php.
 *
 * The markup already ships closed and complete, so this only wires state:
 * open/close, submenu accordion, scroll appearance and focus handling. The
 * breakpoint matches assets/css/negareh-navigation.css.
 */
(() => {
	'use strict';

	const nav = document.querySelector('[data-np-nav]');
	if (!nav) return;

	const burger = nav.querySelector('.np-nav__burger');
	const panel = nav.querySelector('.np-nav__panel');
	const scroll = nav.querySelector('.np-nav__scroll');
	const burgerLabel = nav.querySelector('[data-np-burger-label]');
	if (!burger || !panel) return;

	const desktop = window.matchMedia('(min-width: 990px)');

	// Closed submenus are visibility:hidden, so they stay out of this list.
	const focusableSelector = [
		'.np-nav__list > .np-nav__item > a[href]',
		'.np-nav__list > .np-nav__item > button',
		'.np-nav__item.is-open .np-nav__submenu a[href]',
		'.np-nav__search input',
		'.np-nav__search button',
	].join(', ');

	let isOpen = false;
	let restoreScroll = 0;

	// The markup ships without these so the panel degrades to a plain list.
	panel.setAttribute('aria-hidden', 'true');
	panel.setAttribute('inert', '');
	burger.setAttribute('aria-label', burger.dataset.npOpen || '');

	const lockDocument = () => {
		restoreScroll = window.scrollY || document.documentElement.scrollTop || 0;
		document.documentElement.classList.add('np-nav-locked');
		document.body.style.position = 'fixed';
		document.body.style.top = `-${restoreScroll}px`;
		document.body.style.left = '0';
		document.body.style.right = '0';
	};

	const unlockDocument = () => {
		document.documentElement.classList.remove('np-nav-locked');
		['position', 'top', 'left', 'right'].forEach((property) => document.body.style.removeProperty(property));
		window.scrollTo(0, restoreScroll);
	};

	const collapse = (item) => {
		item.classList.remove('is-open');

		const toggle = item.querySelector('.np-nav__toggle');
		if (!toggle) return;

		toggle.setAttribute('aria-expanded', 'false');
		if (toggle.dataset.npExpand) toggle.setAttribute('aria-label', toggle.dataset.npExpand);
	};

	const collapseAll = (except) => {
		panel.querySelectorAll('.np-nav__item.is-open').forEach((item) => {
			if (item !== except) collapse(item);
		});
	};

	const setOpen = (next) => {
		if (next === isOpen) return;
		isOpen = next;

		nav.classList.toggle('is-open', isOpen);
		burger.setAttribute('aria-expanded', String(isOpen));

		const label = burger.dataset[isOpen ? 'npClose' : 'npOpen'];
		if (label) {
			burger.setAttribute('aria-label', label);
			if (burgerLabel) burgerLabel.textContent = label;
		}

		if (isOpen) {
			panel.removeAttribute('inert');
			panel.setAttribute('aria-hidden', 'false');
			lockDocument();
			requestAnimationFrame(() => {
				const first = panel.querySelector('.np-nav__link');
				if (first) first.focus({ preventScroll: true });
			});
			return;
		}

		panel.setAttribute('inert', '');
		panel.setAttribute('aria-hidden', 'true');
		// Reopening lands on the same view every time.
		collapseAll();
		if (scroll) scroll.scrollTop = 0;
		unlockDocument();
		burger.focus({ preventScroll: true });
	};

	burger.addEventListener('click', () => setOpen(!isOpen));

	// Single-open accordion, so a long submenu never buries the rest of the menu.
	panel.addEventListener('click', (event) => {
		const toggle = event.target.closest('.np-nav__toggle');

		if (toggle) {
			const item = toggle.closest('.np-nav__item');
			if (!item) return;

			const willOpen = !item.classList.contains('is-open');

			collapseAll(item);

			item.classList.toggle('is-open', willOpen);
			toggle.setAttribute('aria-expanded', String(willOpen));

			const label = toggle.dataset[willOpen ? 'npCollapse' : 'npExpand'];
			if (label) toggle.setAttribute('aria-label', label);
			return;
		}

		if (event.target.closest('a[href]')) setOpen(false);
	});

	document.addEventListener('keydown', (event) => {
		if (!isOpen) return;

		if (event.key === 'Escape') {
			event.preventDefault();
			setOpen(false);
			return;
		}

		if (event.key !== 'Tab') return;

		const focusable = [burger, ...panel.querySelectorAll(focusableSelector)];
		if (!focusable.length) return;

		const first = focusable[0];
		const last = focusable[focusable.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	});

	// Floating chips over the hero, flat glass bar once the page scrolls.
	let ticking = false;
	const syncScrollState = () => {
		ticking = false;
		if (desktop.matches) return;
		nav.classList.toggle('is-solid', (window.scrollY || 0) > 6);
	};

	window.addEventListener(
		'scroll',
		() => {
			if (isOpen || ticking) return;
			ticking = true;
			requestAnimationFrame(syncScrollState);
		},
		{ passive: true },
	);

	desktop.addEventListener('change', (event) => {
		if (event.matches) setOpen(false);
	});

	syncScrollState();
})();
