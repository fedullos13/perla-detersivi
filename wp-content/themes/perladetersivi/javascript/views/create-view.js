/**
 * View di Barba con cleanup: `inits` sono funzioni init*(scope) che
 * ritornano una cleanup; i pin vanno messi per primi.
 *
 * @param {string}     namespace
 * @param {Function[]} inits
 */
export function createView(namespace, inits = []) {
	let cleanups = [];

	return {
		namespace,

		afterEnter({ next }) {
			cleanups = inits.map((init) => init(next.container)).filter((fn) => typeof fn === 'function');
		},

		beforeLeave() {
			cleanups.reverse().forEach((cleanup) => cleanup());
			cleanups = [];
		},
	};
}
