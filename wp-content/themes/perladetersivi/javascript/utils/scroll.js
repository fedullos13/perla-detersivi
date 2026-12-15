import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let lenis = null;

export const getLenis = () => lenis;

export function initSmoothScroll() {
	if ('scrollRestoration' in history) {
		history.scrollRestoration = 'manual';
	}
	ScrollTrigger.clearScrollMemory('manual');

	lenis = new Lenis({
		autoRaf: false,
		anchors: true,
		duration: 1.1,
		easing: (t) => 1 - Math.pow(1 - t, 3),
		smoothWheel: true,
	});

	lenis.on('scroll', ScrollTrigger.update);
	gsap.ticker.add((time) => lenis.raf(time * 1000));
	gsap.ticker.lagSmoothing(0);

	// iOS: pagina ripresa dalla cache avanti/indietro o dal multitasking
	window.addEventListener('pageshow', (event) => {
		if (event.persisted) {
			location.reload();
		}
	});
	document.addEventListener('visibilitychange', () => {
		if (document.visibilityState === 'visible') {
			lenis.resize();
			ScrollTrigger.refresh();
		}
	});

	return lenis;
}

export function scrollToTop(immediate = true) {
	if (lenis) {
		lenis.scrollTo(0, { immediate, force: true });
	} else {
		window.scrollTo(0, 0);
	}
}
