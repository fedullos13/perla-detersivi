import { ScrollTrigger } from 'gsap/ScrollTrigger';

/**
 * Bolle di sapone e perle che fluttuano su più profondità e si muovono con
 * lo scroll (parallasse + rotazione).
 * Markup: contenitore `relative` con dentro `<div class="scent-layer" data-scent-layer>`;
 * le sezioni senza z-index, il contenuto `relative z-10`.
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
const PEARL_COLORS = ['#E2508F', '#7C4FD0', '#2D5BD6', '#1FB08E', '#F6D58A'];

export function initScent(scope) {
	const layer = scope.querySelector('[data-scent-layer]');
	if (!layer) {
		return () => {};
	}

	const host = layer.parentElement;
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	let floaters = [];
	let trigger = null;
	let timer = 0;
	let lastW = window.innerWidth;

	const makeFloaters = (W, H) => {
		floaters.forEach((f) => f.remove());
		floaters = [];
		const mobile = W < 768;
		// niente fluttuanti sopra la hero
		const hero = host.querySelector('#hero');
		const startY = hero ? hero.offsetHeight : 0;
		const n = Math.max(0, Math.round((H - startY) / (mobile ? 420 : 260)));
		let seed = 11;
		const rnd = () => {
			seed = (seed * 9301 + 49297) % 233280;
			return seed / 233280;
		};

		for (let i = 0; i < n; i++) {
			const kind = rnd() < 0.68 ? 'bubble' : 'pearl';
			// più profondo = più grande e più veloce
			const depth = 0.3 + rnd() * 1.1;
			const size = kind === 'bubble' ? 16 + depth * 40 : 8 + depth * 14;
			const edgeBias = rnd() < 0.8;
			const x = edgeBias ? (rnd() < 0.5 ? rnd() * 12 : 88 + rnd() * 11) : 15 + rnd() * 70;
			const y = startY + (i / n) * (H - startY) + rnd() * 200;
			const node = document.createElement('span');

			node.className = kind;
			if (kind === 'pearl') {
				node.style.setProperty('--c', PEARL_COLORS[Math.floor(rnd() * PEARL_COLORS.length)]);
			}
			node.classList.add('petal');
			node.style.width = node.style.height = `${size.toFixed(0)}px`;
			node.style.left = `${x.toFixed(2)}%`;
			node.style.top = `${y.toFixed(0)}px`;
			node.style.opacity = kind === 'bubble' ? '1' : (0.45 + depth * 0.4).toFixed(2);
			if (depth < 0.6) {
				node.style.filter = 'blur(1.5px)';
			}
			node.dataset.depth = depth.toFixed(2);
			// la bolla non ruota: il riflesso resta in alto
			node.dataset.spin = kind === 'bubble' ? '0' : ((rnd() - 0.5) * 540).toFixed(0);
			node.dataset.sway = ((rnd() - 0.5) * 60).toFixed(0);
			layer.appendChild(node);
			floaters.push(node);
		}
	};

	const build = () => {
		makeFloaters(host.clientWidth, host.scrollHeight);
		trigger?.kill();
		trigger = null;
		if (reduced) {
			return;
		}

		const items = floaters.map((node) => ({
			node,
			depth: +node.dataset.depth,
			spin: +node.dataset.spin,
			sway: +node.dataset.sway,
		}));

		trigger = ScrollTrigger.create({
			trigger: host,
			start: 'top top',
			end: 'bottom bottom',
			onUpdate(self) {
				const y = window.scrollY;
				items.forEach((s, i) => {
					const dy = -y * (s.depth - 0.5) * 0.35;
					const dx = Math.sin(y / 420 + i) * s.sway;
					s.node.style.transform = `translate3d(${dx.toFixed(1)}px,${dy.toFixed(1)}px,0) rotate(${(self.progress * s.spin).toFixed(1)}deg)`;
				});
			},
		});
	};

	const rebuild = () => {
		clearTimeout(timer);
		timer = setTimeout(() => {
			build();
			ScrollTrigger.refresh();
		}, 180);
	};

	const onResize = () => {
		// ignora la barra degli indirizzi su mobile
		if (Math.abs(window.innerWidth - lastW) < 2) {
			return;
		}
		lastW = window.innerWidth;
		rebuild();
	};

	build();
	if (document.readyState !== 'complete') {
		window.addEventListener('load', rebuild, { once: true });
	}
	window.addEventListener('resize', onResize);

	return () => {
		clearTimeout(timer);
		window.removeEventListener('load', rebuild);
		window.removeEventListener('resize', onResize);
		trigger?.kill();
		floaters.forEach((f) => f.remove());
		floaters = [];
	};
}
