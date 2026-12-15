import { getLenis } from './scroll';

/**
 * Tendina "Prodotti" (desktop) e menu mobile a tutto schermo.
 * Globale: init una volta al DOMContentLoaded.
 */
const DURATION = 500;
const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let panel = null;
let toggle = null;
let isOpen = false;
let closing = Promise.resolve();

function initDropdowns() {
	document.querySelectorAll('[data-nav-sub]').forEach((li) => {
		const trigger = li.querySelector('.nav-sub-trigger');
		const set = (value) => {
			li.classList.toggle('is-open', value);
			trigger.setAttribute('aria-expanded', String(value));
		};

		// is-closed: chiusa con Esc o dopo un clic, resta chiusa finché il mouse non rientra o il focus non esce
		li.addEventListener('mouseenter', () => {
			li.classList.remove('is-closed');
			set(true);
		});
		li.addEventListener('mouseleave', () => {
			li.classList.remove('is-closed');
			set(false);
		});
		li.addEventListener('focusin', () => {
			if (!li.classList.contains('is-closed')) {
				set(true);
			}
		});
		li.addEventListener('focusout', (event) => {
			if (!li.contains(event.relatedTarget)) {
				li.classList.remove('is-closed');
				set(false);
			}
		});
		li.addEventListener('keydown', (event) => {
			if (event.key === 'Escape') {
				set(false);
				li.classList.add('is-closed');
				trigger.focus();
			}
		});
		li.querySelectorAll('.nav-sub-link').forEach((link) => {
			link.addEventListener('click', () => {
				set(false);
				li.classList.add('is-closed');
			});
		});
	});
}

export function openMenu() {
	if (!panel || isOpen) {
		return;
	}
	isOpen = true;
	panel.inert = false;
	panel.dataset.open = 'true';
	toggle.setAttribute('aria-expanded', 'true');
	getLenis()?.stop();
	panel.querySelector('[data-nav-close]')?.focus();
}

/**
 * @param {boolean} restoreFocus Rimette il focus sul bottone del menu.
 * @return {Promise<void>} risolta a pannello chiuso (anche se la chiusura è già in corso)
 */
export function closeMenu(restoreFocus = true) {
	if (!panel || !isOpen) {
		return closing;
	}
	isOpen = false;
	panel.dataset.open = 'false';
	panel.inert = true;
	toggle.setAttribute('aria-expanded', 'false');
	getLenis()?.start();
	if (restoreFocus) {
		toggle.focus({ preventScroll: true });
	}
	closing = new Promise((resolve) => setTimeout(resolve, reduced() ? 0 : DURATION));
	return closing;
}

export function initMenu() {
	initDropdowns();

	panel = document.getElementById('nav-mobile');
	toggle = document.querySelector('[data-nav-toggle]');
	if (!panel || !toggle) {
		return;
	}

	toggle.addEventListener('click', openMenu);
	panel.querySelector('[data-nav-close]')?.addEventListener('click', () => closeMenu());
	panel.addEventListener('click', (event) => {
		if (event.target.closest('a[href]')) {
			closeMenu(false);
		}
	});
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && isOpen) {
			closeMenu();
		}
	});

	panel.querySelectorAll('[data-sub-toggle]').forEach((button) => {
		const list = document.getElementById(button.getAttribute('aria-controls'));
		const icon = button.querySelector('svg');
		button.addEventListener('click', () => {
			const value = button.getAttribute('aria-expanded') !== 'true';
			button.setAttribute('aria-expanded', String(value));
			list?.classList.toggle('hidden', !value);
			if (icon) {
				icon.style.transform = value ? 'rotate(180deg)' : '';
			}
		});
	});

	// passando a desktop il menu mobile non serve più
	window.matchMedia('(min-width: 80rem)').addEventListener('change', (event) => {
		if (event.matches) {
			closeMenu(false);
		}
	});
}
