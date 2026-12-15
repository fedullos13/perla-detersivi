import { gsap } from 'gsap';
import { reducedMotion } from './animations';

/**
 * Pagina prodotto: galleria a miniature, formato (varianti: prezzo, foto, variante nel modulo),
 * quantità, barra d'acquisto su mobile,
 * immagine della descrizione che sale e poi fluttua.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initProduct(scope) {
	const listeners = [];
	const on = (el, type, fn) => {
		el.addEventListener(type, fn);
		listeners.push([el, type, fn]);
	};
	const timers = [];

	scope.querySelectorAll('[data-qty]').forEach((wrap) => {
		const input = wrap.querySelector('input');
		wrap.querySelectorAll('[data-step]').forEach((button) => {
			on(button, 'click', () => {
				input.value = Math.min(99, Math.max(1, (Number(input.value) || 1) + Number(button.dataset.step)));
			});
		});
	});

	const main = scope.querySelector('[data-gallery-main]');
	const thumbs = [...scope.querySelectorAll('[data-thumb]')];
	thumbs.forEach((thumb) => {
		on(thumb, 'click', () => {
			thumbs.forEach((other) => {
				const active = other === thumb;
				other.setAttribute('aria-pressed', String(active));
				other.classList.toggle('ring-navy-800', active);
				other.classList.toggle('ring-transparent', !active);
			});
			main.style.opacity = 0;
			timers.push(
				setTimeout(() => {
					main.removeAttribute('srcset');
					main.src = thumb.dataset.thumb;
					main.alt = thumb.dataset.alt;
					main.style.opacity = 1;
				}, 200)
			);
		});
	});

	const variants = [...scope.querySelectorAll('input[data-variant]')];
	const showImage = (src) => {
		const thumb = thumbs.find((item) => item.dataset.thumb === src);
		if (thumb) {
			thumb.click();
		} else if (main && src) {
			main.removeAttribute('srcset');
			main.src = src;
		}
	};
	variants.forEach((input) => {
		on(input, 'change', () => {
			const data = JSON.parse(input.dataset.variant);
			const form = input.form;
			form.querySelector('[data-variation-id]').value = data.id;
			const submit = form.querySelector('[name="add-to-cart"]');
			submit.dataset.productId = data.id;
			submit.disabled = !data.buy;
			scope.querySelector('[data-sticky-submit]')?.toggleAttribute('disabled', !data.buy);
			scope.querySelectorAll('[data-variant-price]').forEach((el) => {
				el.innerHTML = data.prezzo;
			});
			scope.querySelectorAll('[data-variant-misura]').forEach((el) => {
				el.textContent = data.misura;
			});
			showImage(data.img);
		});
	});

	let observer;
	const sticky = scope.querySelector('[data-sticky-buy]');
	const form = scope.querySelector('[data-product-form]');
	if (sticky && form && 'IntersectionObserver' in window) {
		observer = new IntersectionObserver(([entry]) => {
			sticky.dataset.show = String(!entry.isIntersecting && entry.boundingClientRect.top < 0);
		});
		observer.observe(form);
	}

	const ctx = gsap.context(() => {
		const fairy = scope.querySelector('[data-fairy]');
		if (fairy && !reducedMotion()) {
			gsap.from(fairy, {
				y: 60,
				opacity: 0,
				duration: 1.2,
				ease: 'expo.out',
				scrollTrigger: { trigger: fairy, start: 'top 85%' },
				onComplete: () => gsap.to(fairy, { y: -12, duration: 2.6, ease: 'sine.inOut', repeat: -1, yoyo: true }),
			});
		}
	}, scope);

	return () => {
		listeners.forEach(([el, type, fn]) => el.removeEventListener(type, fn));
		timers.forEach(clearTimeout);
		observer?.disconnect();
		ctx.revert();
	};
}
