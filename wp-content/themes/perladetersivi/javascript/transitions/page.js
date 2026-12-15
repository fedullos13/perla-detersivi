import { gsap } from 'gsap';

/**
 * Transizione tra le pagine: View Transitions API sulle "foto" delle due
 * pagine, nessun transform sul DOM (romperebbe i pin). Senza API o con
 * "riduci movimento": dissolvenza del container.
 */
const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const useViewTransition = () => typeof document.startViewTransition === 'function' && !reduced();

const HERO_WAIT = 800;
// Chrome annulla la transizione se la callback supera ~4s
const SAFETY = 3500;

let finishSwap = null;
let safetyTimer = 0;

/**
 * Scatta la foto della pagina in uscita: da chiamare prima delle cleanup.
 *
 * @return {Promise<void>} risolta quando la foto è presa
 */
export function capturePage() {
	if (!useViewTransition()) {
		return Promise.resolve();
	}

	return new Promise((captured) => {
		const transition = document.startViewTransition(
			() =>
				new Promise((resolve) => {
					finishSwap = resolve;
					safetyTimer = setTimeout(endPageTransition, SAFETY);
					captured();
				})
		);
		transition.finished.catch(() => {});
	});
}

/**
 * Chiude la transizione: la pagina nuova viene mostrata.
 */
export function endPageTransition() {
	clearTimeout(safetyTimer);
	if (finishSwap) {
		finishSwap();
		finishSwap = null;
	}
}

function waitHero(container) {
	const img = container.querySelector('img[fetchpriority="high"], [data-hero] img');
	if (!img || typeof img.decode !== 'function') {
		return Promise.resolve();
	}
	return Promise.race([
		img.decode().catch(() => {}),
		new Promise((resolve) => setTimeout(resolve, HERO_WAIT)),
	]);
}

export const pageTransition = {
	name: 'page',

	leave({ current }) {
		if (finishSwap) {
			return;
		}
		return gsap.to(current.container, { autoAlpha: 0, duration: 0.3, ease: 'power1.out' });
	},

	async enter({ next }) {
		await waitHero(next.container);
		if (finishSwap) {
			return;
		}
		gsap.fromTo(
			next.container,
			{ autoAlpha: 0 },
			{ autoAlpha: 1, duration: 0.6, ease: 'power1.out', clearProps: 'opacity,visibility' }
		);
	},
};
