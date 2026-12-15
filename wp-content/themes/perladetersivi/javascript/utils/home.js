import { gsap } from 'gsap';
import { reducedMotion } from './animations';

/**
 * Comportamenti delle sezioni della home (tutti init*(scope) con cleanup).
 */
const noop = () => {};

/**
 * Categorie: chevron per scorrere le card (mobile e tablet).
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initCatTrack(scope) {
	const track = scope.querySelector('[data-cat-track]');
	const prev = scope.querySelector('[data-cat-prev]');
	const next = scope.querySelector('[data-cat-next]');
	if (!track || !prev || !next) {
		return noop;
	}

	const behavior = reducedMotion() ? 'auto' : 'smooth';
	const step = () => {
		const li = track.querySelector('li');
		return li ? li.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 16) : track.clientWidth * 0.8;
	};
	const update = () => {
		const max = track.scrollWidth - track.clientWidth - 2;
		prev.disabled = track.scrollLeft <= 2;
		next.disabled = track.scrollLeft >= max;
	};
	const goPrev = () => track.scrollBy({ left: -step(), behavior });
	const goNext = () => track.scrollBy({ left: step(), behavior });

	prev.addEventListener('click', goPrev);
	next.addEventListener('click', goNext);
	track.addEventListener('scroll', update, { passive: true });
	window.addEventListener('resize', update);
	update();

	return () => {
		prev.removeEventListener('click', goPrev);
		next.removeEventListener('click', goNext);
		track.removeEventListener('scroll', update);
		window.removeEventListener('resize', update);
	};
}

/**
 * Entrate delle sezioni: card delle categorie, kit, mascotte, linea del tempo.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initHomeMotion(scope) {
	if (reducedMotion()) {
		return noop;
	}

	const ctx = gsap.context(() => {
		const cards = gsap.utils.toArray('[data-cat-card]', scope);
		if (cards.length) {
			gsap.from(cards, {
				y: 50,
				opacity: 0,
				duration: 1.1,
				ease: 'expo.out',
				stagger: 0.08,
				scrollTrigger: { trigger: cards[0].parentNode, start: 'top 82%' },
			});
		}

		const kit = scope.querySelector('[data-kit-packs]');
		if (kit) {
			const trigger = { trigger: kit, start: 'top 85%' };
			gsap.from(kit.querySelectorAll('.kit-pack'), { y: 80, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.12, scrollTrigger: trigger });
			gsap.from(kit.querySelectorAll('.kit-plus'), { scale: 0, opacity: 0, duration: 0.7, ease: 'back.out(2.4)', stagger: 0.1, delay: 0.35, scrollTrigger: { ...trigger } });
		}

		const bubble = scope.querySelector('[data-bubble]');
		if (bubble) {
			gsap.from(bubble, { scale: 0.4, rotate: -12, opacity: 0, duration: 0.9, ease: 'back.out(2.2)', transformOrigin: '100% 100%', scrollTrigger: { trigger: bubble, start: 'top 85%' } });
		}

		// la mascotte sale dal basso e solo dopo inizia a fluttuare
		const perla = scope.querySelector('[data-perla-mascot]');
		if (perla) {
			gsap.from(perla, {
				y: 90,
				opacity: 0,
				duration: 1.3,
				ease: 'expo.out',
				scrollTrigger: { trigger: perla, start: 'top 85%' },
				onComplete: () => gsap.to(perla, { y: -12, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }),
			});
		}

		const mascot = scope.querySelector('[data-mascot]');
		if (mascot) {
			gsap.fromTo(mascot, { rotate: -4 }, { rotate: 4, duration: 1.6, ease: 'sine.inOut', yoyo: true, repeat: -1, transformOrigin: '50% 90%' });
		}

		gsap.utils.toArray('[data-tl-item]', scope).forEach((item) => {
			const trigger = { trigger: item, start: 'top 82%' };
			gsap.from(item, { x: 30, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: trigger });
			gsap.from(item.querySelector('.pearl'), { scale: 0, duration: 0.8, ease: 'back.out(3)', scrollTrigger: { ...trigger } });
		});
	}, scope);

	return () => ctx.revert();
}

/**
 * Kit senza prodotto collegato: il bottone non fa nulla.
 *
 * @param {Element} scope
 */
export function initDemoForms(scope) {
	const form = scope.querySelector('[data-kit-demo]');
	const stop = (event) => event.preventDefault();
	form?.addEventListener('submit', stop);

	return () => form?.removeEventListener('submit', stop);
}
