import { ScrollTrigger } from 'gsap/ScrollTrigger';

/**
 * Filtri della Scuola del Pulito: due gruppi a pillola (format, argomento), combinabili,
 * senza ricaricare la pagina. Un clic sulla pillola attiva la toglie.
 *
 * @param {Element} scope
 */
export function initScuolaFilters(scope) {
	const root = scope.querySelector('[data-scuola]');
	if (!root) {
		return () => {};
	}

	const buttons = [...root.querySelectorAll('[data-filtro]')];
	const cards = [...root.querySelectorAll('[data-articolo]')];
	const empty = root.querySelector('[data-scuola-vuoto]');
	const state = { format: '', argomento: '' };

	const matches = (card, key) => !state[key] || (card.dataset[key] || '').split(' ').includes(state[key]);

	const apply = () => {
		let shown = 0;
		cards.forEach((card) => {
			const ok = matches(card, 'format') && matches(card, 'argomento');
			card.hidden = !ok;
			shown += ok ? 1 : 0;
		});
		buttons.forEach((button) => {
			button.setAttribute('aria-pressed', String(state[button.dataset.filtro] === button.dataset.valore));
		});
		if (empty) {
			empty.hidden = shown > 0;
		}
		ScrollTrigger.refresh();
	};

	const onClick = (event) => {
		const button = event.target.closest('[data-filtro]');
		if (!button) {
			return;
		}
		const key = button.dataset.filtro;
		state[key] = state[key] === button.dataset.valore ? '' : button.dataset.valore;
		apply();
	};

	root.addEventListener('click', onClick);

	return () => root.removeEventListener('click', onClick);
}
