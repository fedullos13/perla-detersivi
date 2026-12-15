import { getLenis } from './scroll';

/**
 * Pannello laterale del carrello (#carrello). Globale: init una volta.
 * Il contenuto lo aggiornano i frammenti di WooCommerce.
 */
const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let drawer = null;
let lastFocus = null;
let hideTimer = 0;

const isOpen = () => !!drawer && drawer.classList.contains('is-open');

export function openCart() {
	if (!drawer || isOpen()) {
		return;
	}
	clearTimeout(hideTimer);
	lastFocus = document.activeElement;
	drawer.hidden = false;
	drawer.inert = false;
	// reflow: la transizione parte dallo stato chiuso
	void drawer.offsetWidth;
	drawer.classList.add('is-open');
	getLenis()?.stop();
	drawer.querySelector('.cart-x')?.focus();
}

export function closeCart() {
	if (!isOpen()) {
		return;
	}
	drawer.classList.remove('is-open');
	drawer.inert = true;
	getLenis()?.start();
	hideTimer = setTimeout(
		() => {
			drawer.hidden = true;
		},
		reduced() ? 0 : 450
	);
	lastFocus?.focus({ preventScroll: true });
}

function trapFocus(event) {
	const focusable = [...drawer.querySelectorAll('button, a[href]')].filter((el) => el.offsetParent);
	if (!focusable.length) {
		return;
	}
	const first = focusable[0];
	const last = focusable[focusable.length - 1];
	if (event.shiftKey && document.activeElement === first) {
		event.preventDefault();
		last.focus();
	} else if (!event.shiftKey && document.activeElement === last) {
		event.preventDefault();
		first.focus();
	}
}

export function initCart() {
	drawer = document.querySelector('[data-cart]');
	if (!drawer) {
		return;
	}

	document.addEventListener('click', (event) => {
		if (event.target.closest('[data-cart-open]')) {
			event.preventDefault();
			openCart();
			return;
		}
		if (drawer.contains(event.target) && event.target.closest('[data-cart-close]')) {
			closeCart();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (!isOpen()) {
			return;
		}
		if (event.key === 'Escape') {
			closeCart();
		} else if (event.key === 'Tab') {
			trapFocus(event);
		}
	});
}
