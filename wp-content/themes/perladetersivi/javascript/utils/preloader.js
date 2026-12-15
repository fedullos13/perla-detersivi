/**
 * Preloader: a sito caricato le bolle salgono e sfumano, poi parte la pagina.
 * Solo al primo caricamento della sessione (classe `is-loading` messa in wp_head).
 */
const queue = [];
let ready = false;

/**
 * Esegue `fn` quando il preloader se n'è andato (subito se non c'è).
 *
 * @param {Function} fn
 */
export function whenSiteReady(fn) {
	if (ready) {
		fn();
	} else {
		queue.push(fn);
	}
}

export function initPreloader(lenis) {
	const root = document.documentElement;
	const el = document.querySelector('[data-preloader]');

	if (!el || !root.classList.contains('is-loading')) {
		el?.remove();
		ready = true;
		return;
	}

	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	// ms minimi di visibilità, da inizio navigazione
	const MIN = reduced ? 400 : 1600;
	let finished = false;

	lenis?.stop();

	const finish = () => {
		if (finished) {
			return;
		}
		finished = true;
		setTimeout(
			() => {
				el.classList.add('is-done');
				root.classList.remove('is-loading');
				lenis?.start();
				try {
					sessionStorage.setItem('perla-intro', '1');
				} catch {
					// sessionStorage non disponibile
				}
				// la pagina parte mentre il velo sfuma
				setTimeout(
					() => {
						ready = true;
						queue.splice(0).forEach((fn) => fn());
					},
					reduced ? 0 : 800
				);
				setTimeout(() => el.remove(), 2000);
			},
			Math.max(0, MIN - performance.now())
		);
	};

	if (document.readyState === 'complete') {
		finish();
	} else {
		window.addEventListener('load', finish, { once: true });
	}
	// se qualche risorsa non arriva, il sito si apre comunque
	setTimeout(finish, 7000);
}
