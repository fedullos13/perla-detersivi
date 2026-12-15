/**
 * Posizione di scroll per voce della cronologia (indietro/avanti con Barba).
 */
const KEY = 'perla-scroll';
let paused = false;
let timer = 0;
let pending = null;

const read = () => {
	try {
		return JSON.parse(sessionStorage.getItem(KEY)) || {};
	} catch {
		return {};
	}
};

const write = (key, y) => {
	const data = read();
	data[key] = y;
	try {
		sessionStorage.setItem(KEY, JSON.stringify(data));
	} catch {
		// sessionStorage non disponibile
	}
};

// la chiave si legge al momento dello scroll: Barba cambia history.state già al clic
const entryKey = () => `${history.state?.index ?? 0}|${location.pathname}${location.search}`;

function flush() {
	clearTimeout(timer);
	if (pending) {
		write(pending.key, pending.y);
		pending = null;
	}
}

export function initHistoryScroll(lenis) {
	lenis.on('scroll', () => {
		if (paused) {
			return;
		}
		pending = { key: entryKey(), y: Math.round(window.scrollY) };
		clearTimeout(timer);
		timer = setTimeout(flush, 120);
	});
}

export function pauseHistoryScroll(value) {
	if (value) {
		flush();
	}
	paused = value;
}

export function savedScroll() {
	return read()[entryKey()];
}
