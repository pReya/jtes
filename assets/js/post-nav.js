/**
 * ← / → on an article jump to the previous / next post,
 * following the links of the post navigation at the bottom.
 * Stays out of the way while typing, with modifier keys held
 * (Alt+← is "back" in most browsers) and inside widgets that
 * use the arrow keys themselves.
 */

const ignore = 'input, textarea, select, [contenteditable]:not([contenteditable="false"]), [data-menu], [data-slider]';

/** @param {HTMLElement} nav */
export default function init(nav) {
	const links = {
		ArrowLeft: nav.querySelector('a[rel="prev"]'),
		ArrowRight: nav.querySelector('a[rel="next"]'),
	};

	document.addEventListener('keydown', (event) => {
		const link = links[event.key];

		if (!link || event.defaultPrevented || event.repeat) return;
		if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
		if (event.target instanceof Element && event.target.closest(ignore)) return;

		event.preventDefault();
		link.click();
	});
}
