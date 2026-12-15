import { gsap } from 'gsap';
import Swiper from 'swiper';
import { Autoplay, EffectFade, Keyboard, Navigation, Pagination } from 'swiper/modules';
import { whenSiteReady } from './preloader';
import { reducedMotion } from './animations';

/**
 * Slider della hero: dissolvenza, autoplay 7 s (parte dopo il preloader),
 * pausa con mouse e focus, frecce, pallini, tastiera, swipe.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initHeroSlider(scope) {
	const root = scope.querySelector('[data-hero-slider]');
	const el = root?.querySelector('[data-hero-swiper]');

	if (!el || el.querySelectorAll('.swiper-slide').length < 2) {
		return () => {};
	}

	const reduced = reducedMotion();
	const label = el.dataset.dotLabel || '%d';

	const swiper = new Swiper(el, {
		modules: [Autoplay, EffectFade, Keyboard, Navigation, Pagination],
		effect: 'fade',
		fadeEffect: { crossFade: true },
		speed: reduced ? 0 : 800,
		rewind: true,
		autoplay: reduced ? false : { delay: 7000, pauseOnMouseEnter: true, disableOnInteraction: false },
		keyboard: { enabled: true, onlyInViewport: true },
		navigation: {
			prevEl: root.querySelector('[data-hero-prev]'),
			nextEl: root.querySelector('[data-hero-next]'),
		},
		pagination: {
			el: root.querySelector('[data-hero-dots]'),
			clickable: true,
			bulletClass: 'hero-dot',
			bulletActiveClass: 'is-active',
			renderBullet: (i, className) =>
				`<button type="button" class="${className}" aria-label="${label.replace('%d', i + 1)}"></button>`,
		},
		on: {
			slideChangeTransitionStart(s) {
				if (reduced) {
					return;
				}
				const slide = s.slides[s.activeIndex];
				gsap.fromTo(
					slide.querySelectorAll('[data-split], [data-reveal]'),
					{ y: 26, opacity: 0 },
					{ y: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.08, delay: 0.15, overwrite: true }
				);
				const banner = slide.querySelector('[data-hero-banner]');
				if (banner) {
					gsap.fromTo(banner, { scale: 1.05 }, { scale: 1, duration: 1.6, ease: 'expo.out' });
				}
			},
		},
	});

	if (swiper.autoplay?.running) {
		swiper.autoplay.stop();
	}
	if (!reduced) {
		whenSiteReady(() => {
			if (!swiper.destroyed) {
				swiper.autoplay.start();
			}
		});
	}

	const pause = () => swiper.autoplay?.stop();
	root.addEventListener('focusin', pause);

	return () => {
		root.removeEventListener('focusin', pause);
		swiper.destroy(true, true);
	};
}
