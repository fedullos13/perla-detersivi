import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { whenSiteReady } from './preloader';

/**
 * Animazioni generiche: tutte init*(scope) che ritornano una cleanup.
 */
export const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const noop = () => {};

/**
 * Colonne ferme durante lo scroll (al posto di position: sticky), solo da 1024px.
 * `data-pin` sull'elemento, `data-pin-top` = distanza in px sotto l'header.
 * Il pin dura per tutta l'altezza del genitore.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initPins(scope) {
	const mm = gsap.matchMedia();

	mm.add('(min-width: 1024px)', () => {
		gsap.utils.toArray('[data-pin]', scope).forEach((el) => {
			const parent = el.parentElement;
			const gap = Number(el.dataset.pinTop) || 0;
			const header = document.getElementById('site-header');

			ScrollTrigger.create({
				trigger: el,
				start: () => `top top+=${(header?.offsetHeight || 0) + gap}`,
				end: () => `+=${Math.max(0, parent.offsetHeight - el.offsetHeight)}`,
				pin: true,
				pinSpacing: false,
				invalidateOnRefresh: true,
				anticipatePin: ScrollTrigger.isTouch ? 1 : 0,
			});
		});
	});

	return () => mm.revert();
}

/**
 * Titoli a righe (`data-split`) e blocchi (`data-reveal`) che entrano dal basso.
 * Nella hero partono dopo il preloader (solo la prima slide); altrove allo scroll.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initReveals(scope) {
	if (reducedMotion()) {
		return noop;
	}

	const ctx = gsap.context(() => {
		const intro = [];
		const inIntro = (el) => {
			const hero = el.closest('#hero, [data-product-hero]');
			if (!hero) {
				return false;
			}
			const slide = el.closest('.swiper-slide');
			return !slide || slide === slide.parentElement.firstElementChild;
		};
		const skip = (el) => el.closest('#hero, [data-product-hero]') && !inIntro(el);

		gsap.utils.toArray('[data-split]', scope).forEach((line, i) => {
			if (skip(line)) {
				return;
			}
			const hero = inIntro(line);
			const tween = gsap.from(line, {
				yPercent: 60,
				opacity: 0,
				filter: 'blur(10px)',
				duration: 1.2,
				ease: 'expo.out',
				delay: (i % 2) * 0.12,
				paused: hero,
				scrollTrigger: hero ? undefined : { trigger: line, start: 'top 88%' },
			});
			if (hero) {
				intro.push(tween);
			}
		});

		gsap.utils.toArray('[data-reveal]', scope).forEach((el, i) => {
			if (skip(el)) {
				return;
			}
			const hero = inIntro(el);
			const tween = gsap.from(el, {
				y: 28,
				opacity: 0,
				duration: 1,
				ease: 'expo.out',
				delay: hero ? 0.35 + i * 0.1 : 0,
				paused: hero,
				scrollTrigger: hero ? undefined : { trigger: el, start: 'top 90%' },
			});
			if (hero) {
				intro.push(tween);
			}
		});

		// la foto della hero entra con un leggero zoom e, su desktop, scorre più lenta
		gsap.utils.toArray('[data-hero-banner]', scope).forEach((banner, i) => {
			if (i === 0) {
				intro.push(gsap.from(banner, { scale: 1.08, duration: 2.2, ease: 'expo.out', paused: true }));
			}
			if (window.matchMedia('(min-width: 1024px)').matches) {
				gsap.to(banner, {
					yPercent: 8,
					ease: 'none',
					scrollTrigger: { trigger: banner, start: 'top top', end: 'bottom top', scrub: true },
				});
			}
		});

		whenSiteReady(() => intro.forEach((tween) => tween.play(0)));
	}, scope);

	return () => ctx.revert();
}

/**
 * Numeri che contano fino a `data-count-to` quando entrano.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initCountTo(scope) {
	if (reducedMotion()) {
		return noop;
	}

	const ctx = gsap.context(() => {
		gsap.utils.toArray('[data-count-to]', scope).forEach((el) => {
			const counter = { v: 0 };
			gsap.to(counter, {
				v: Number(el.dataset.countTo),
				duration: 2,
				ease: 'expo.out',
				scrollTrigger: { trigger: el, start: 'top 85%' },
				onUpdate: () => {
					el.textContent = Math.round(counter.v);
				},
			});
		});
	}, scope);

	return () => ctx.revert();
}

/**
 * Foto dei prodotti: dissolvenza quando sono caricate.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initImgFade(scope) {
	scope.querySelectorAll('.prod-img, .cat-pack').forEach((img) => {
		if (img.complete && img.naturalWidth) {
			return;
		}
		img.classList.add('img-fade');
		const done = () => img.classList.add('is-loaded');
		img.addEventListener('load', done, { once: true });
		img.addEventListener('error', done, { once: true });
	});

	return noop;
}
