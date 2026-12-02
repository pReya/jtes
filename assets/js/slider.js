/**
 * Scroll-snap slider with prev/next buttons, arrow keys and an optional autoplay.
 * The track stays a native, swipeable scroll container; we only scroll it.
 */
const AUTOPLAY_DELAY = 6000;
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/** @param {HTMLElement} slider */
export default function init(slider) {
	const track = slider.querySelector('[data-slider-track]');
	const prev = slider.querySelector('[data-slider-prev]');
	const next = slider.querySelector('[data-slider-next]');
	const slides = [...track.children];

	if (slides.length < 2) return;

	prev.hidden = false;
	next.hidden = false;

	const behavior = () => (reducedMotion.matches ? 'instant' : 'smooth');

	const currentIndex = () => Math.round(track.scrollLeft / track.clientWidth);

	const goTo = (index) => {
		const target = (index + slides.length) % slides.length; // wrap around
		track.scrollTo({ left: target * track.clientWidth, behavior: behavior() });
	};

	const step = (direction) => goTo(currentIndex() + direction);

	prev.addEventListener('click', () => step(-1));
	next.addEventListener('click', () => step(1));

	track.addEventListener('keydown', (event) => {
		const direction = { ArrowLeft: -1, ArrowRight: 1 }[event.key];

		if (direction) {
			event.preventDefault();
			step(direction);
		}
	});

	// hide off-screen slides from assistive tech and keyboard focus
	const observer = new IntersectionObserver(
		(entries) => {
			for (const { target, isIntersecting } of entries) {
				target.inert = !isIntersecting;
			}
		},
		{ root: track, threshold: 0.6 },
	);
	slides.forEach((slide) => observer.observe(slide));

	// ---- autoplay: pauses on hover, focus, hidden tab and reduced motion
	let timer = null;
	let hovered = false;
	let focused = false;

	const stop = () => {
		clearInterval(timer);
		timer = null;
	};

	const start = () => {
		stop();
		if (reducedMotion.matches || hovered || focused || document.hidden) return;
		timer = setInterval(() => step(1), AUTOPLAY_DELAY);
	};

	slider.addEventListener('pointerenter', () => { hovered = true; stop(); });
	slider.addEventListener('pointerleave', () => { hovered = false; start(); });
	slider.addEventListener('focusin', () => { focused = true; stop(); });
	slider.addEventListener('focusout', (event) => {
		if (!slider.contains(event.relatedTarget)) {
			focused = false;
			start();
		}
	});
	document.addEventListener('visibilitychange', start);
	reducedMotion.addEventListener('change', start);

	start();
}
