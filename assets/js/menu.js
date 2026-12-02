/**
 * Mobile menu: hamburger toggle plus nested disclosures for submenus.
 * On wide screens the submenus open on hover/focus via CSS only.
 */
const mobile = window.matchMedia('(width < 1020px)');

/** @param {HTMLElement} menu */
export default function init(menu) {
	const toggle = menu.querySelector('.menu__toggle');
	const list = menu.querySelector('.menu__list');
	const subToggles = [...menu.querySelectorAll('.menu__sub-toggle')];

	if (!toggle || !list) return;

	menu.classList.add('is-enhanced');
	toggle.hidden = false;

	const setOpen = (open) => {
		menu.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', String(open));
	};

	toggle.addEventListener('click', () => setOpen(!menu.classList.contains('is-open')));

	for (const button of subToggles) {
		button.addEventListener('click', () => {
			const expanded = button.getAttribute('aria-expanded') === 'true';
			button.setAttribute('aria-expanded', String(!expanded));
		});
	}

	// Escape closes the innermost open level and returns focus to its toggle
	menu.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;

		const openSub = event.target.closest('.menu__sub')?.previousElementSibling;

		if (openSub?.matches('.menu__sub-toggle[aria-expanded="true"]')) {
			openSub.setAttribute('aria-expanded', 'false');
			openSub.focus();
		} else if (menu.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	// close when clicking elsewhere
	document.addEventListener('click', (event) => {
		if (!menu.contains(event.target)) {
			setOpen(false);
			subToggles.forEach((button) => button.setAttribute('aria-expanded', 'false'));
		}
	});

	// reset state when switching between mobile and desktop layouts
	mobile.addEventListener('change', () => {
		setOpen(false);
		subToggles.forEach((button) => button.setAttribute('aria-expanded', 'false'));
	});
}
