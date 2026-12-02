/**
 * "Mehr laden": fetches the next page as JSON content representation,
 * appends the rendered cards and keeps the link pointing at the next page.
 * With `data-infinite` the next page loads automatically as soon as the
 * button comes close to the viewport; the button stays as a manual fallback.
 * Without JS the link simply opens /page:2, /page:3, …
 */

/** @param {HTMLAnchorElement} button */
export default function init(button) {
	const grid = document.getElementById(button.getAttribute('aria-controls'));
	const container = button.closest('.load-more');
	const status = container?.querySelector('[role="status"]');

	if (!grid) return;

	const observer =
		'infinite' in button.dataset
			? new IntersectionObserver(
					(entries) => {
						if (entries.some((entry) => entry.isIntersecting)) loadNext();
					},
					{ rootMargin: '0px 0px 600px 0px' },
				)
			: null;

	observer?.observe(button);

	button.addEventListener('click', (event) => {
		event.preventDefault();
		loadNext({ moveFocus: true });
	});

	async function loadNext({ moveFocus = false } = {}) {
		if (button.getAttribute('aria-busy') === 'true') return;

		const pageUrl = button.href;
		button.setAttribute('aria-busy', 'true');
		button.textContent = 'Lädt …';

		try {
			const response = await fetch(button.dataset.loadMore, {
				headers: { Accept: 'application/json' },
			});

			if (!response.ok) throw new Error(`HTTP ${response.status}`);

			/** @type {{ html: string, next: string|null, nextJson: string|null, page: number, pages: number }} */
			const data = await response.json();

			const fragment = document.createRange().createContextualFragment(data.html);
			const cards = [...fragment.querySelectorAll('.card')];
			cards.forEach((card) => card.classList.add('is-new'));
			grid.append(fragment);

			// remember where we are without adding history entries
			history.replaceState(history.state, '', pageUrl);

			if (status) status.textContent = `${cards.length} weitere Sets geladen (Seite ${data.page} von ${data.pages}).`;

			// keyboard users who clicked land on the first new card;
			// automatic loads must not steal focus while scrolling
			if (moveFocus) cards[0]?.querySelector('.card__title a')?.focus({ preventScroll: true });

			if (data.next && data.nextJson) {
				button.href = data.next;
				button.dataset.loadMore = data.nextJson;
				button.textContent = 'Mehr laden';
				button.removeAttribute('aria-busy');

				// the observer only reports changes – if the button is still
				// within reach (short page, tall screen) re-observing fires again
				observer?.unobserve(button);
				observer?.observe(button);
			} else {
				observer?.disconnect();
				container?.remove();
			}
		} catch (error) {
			console.error(error);
			observer?.disconnect();

			if (moveFocus) {
				// fall back to a regular page load
				window.location.href = pageUrl;
			} else {
				// don't navigate away mid-scroll – leave the button for a manual retry
				button.textContent = 'Mehr laden';
				button.removeAttribute('aria-busy');
			}
		}
	}
}
