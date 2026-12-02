/**
 * Entry point: only loads the modules a page actually needs.
 * Everything here is progressive enhancement – the site works without it.
 */
const modules = [
	['[data-menu]', () => import('./menu.js')],
	['[data-slider]', () => import('./slider.js')],
	['[data-load-more]', () => import('./load-more.js')],
	['[data-embed]', () => import('./embed.js')],
	['[data-post-nav]', () => import('./post-nav.js')],
];

for (const [selector, load] of modules) {
	const elements = document.querySelectorAll(selector);

	if (elements.length === 0) continue;

	load()
		.then(({ default: init }) => elements.forEach((element) => init(element)))
		.catch((error) => console.error(`Could not enhance ${selector}`, error));
}
