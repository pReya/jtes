/**
 * Click-to-load embeds: the iframe lives in an inert <template>
 * and is only inserted after the visitor asked for it.
 */

/** @param {HTMLElement} figure */
export default function init(figure) {
	const template = figure.querySelector('template[data-embed-template]');
	const button = figure.querySelector('[data-embed-load]');
	const placeholder = figure.querySelector('.embed__placeholder');

	if (!template || !button) return;

	button.hidden = false;

	button.addEventListener('click', () => {
		const content = template.content.cloneNode(true);
		const iframe = content.querySelector('iframe');

		placeholder.replaceWith(content);
		figure.classList.add('is-loaded');
		iframe?.focus();
	}, { once: true });
}
