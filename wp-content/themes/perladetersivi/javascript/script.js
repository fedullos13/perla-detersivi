import barba from '@barba/core';
import barbaPrefetch from '@barba/prefetch';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

import { initSmoothScroll, getLenis, scrollToTop } from './utils/scroll';
import { initHistoryScroll, pauseHistoryScroll, savedScroll } from './utils/history-scroll';
import { initPreloader } from './utils/preloader';
import { initMenu, closeMenu } from './utils/menu';
import { initCart, closeCart } from './utils/cart';
import { capturePage, endPageTransition, pageTransition } from './transitions/page';
import home from './views/home';
import negozio from './views/negozio';
import testo from './views/testo';
import kit from './views/kit';
import storia from './views/storia';
import scuola from './views/scuola';
import { initShop } from './utils/shop';

/** ScrollTrigger da non uccidere al cambio pagina (elementi globali). */
const PERSISTENT_TRIGGERS = [];

/** Pagine WooCommerce: si caricano per intero (nomi italiani e inglesi, con o senza prefisso lingua). */
const NEGOZIO = /^\/(?:[a-z]{2}\/)?(?:negozio|carrello|pagamento|mio-account|shop|cart|checkout|my-account)(?:\/|$)/;
const FILE = /\.(?:pdf|zip|jpe?g|png|webp|gif|svg|mp4|docx?|xlsx?|csv)$/i;

const samePage = (url) => url.pathname === location.pathname && url.search === location.search;

function preventBarba({ el, href }) {
	const url = new URL(href, location.href);

	return (
		url.origin !== location.origin ||
		/^\/wp-(?:admin|login)/.test(url.pathname) ||
		NEGOZIO.test(url.pathname) ||
		url.searchParams.has('add-to-cart') ||
		FILE.test(url.pathname) ||
		(samePage(url) && !!url.hash) ||
		!!el?.closest('[data-lang-switch]') ||
		el?.hasAttribute('hreflang')
	);
}

/** Link alla pagina corrente: niente ricarica, scroll con Lenis (in cima o all'ancora). */
function initSamePageLinks() {
	document.addEventListener(
		'click',
		(event) => {
			if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
				return;
			}
			const link = event.target.closest('a[href]');
			if (!link || link.closest('[data-cart-open]') || (link.target && link.target !== '_self') || link.hasAttribute('download')) {
				return;
			}
			const url = new URL(link.href, location.href);
			if (url.origin !== location.origin || !samePage(url)) {
				return;
			}
			event.preventDefault();
			const target = url.hash ? document.getElementById(decodeURIComponent(url.hash.slice(1))) : null;
			// force: dal menu mobile Lenis è ancora fermo
			getLenis()?.scrollTo(target || 0, { force: true });
		},
		true
	);
}

/** Classi del <body> della pagina nuova. */
function syncBody(html) {
	const doc = new DOMParser().parseFromString(html, 'text/html');
	document.body.className = doc.body.className;
}

function scrollAfterEnter({ trigger }) {
	if (trigger === 'back' || trigger === 'forward' || trigger === 'popstate') {
		const y = savedScroll();
		if (typeof y === 'number') {
			getLenis()?.scrollTo(y, { immediate: true, force: true });
		}
		return;
	}
	const hash = trigger?.hash;
	const target = hash ? document.getElementById(decodeURIComponent(hash.slice(1))) : null;
	if (target) {
		getLenis()?.scrollTo(target, { immediate: true, force: true });
	}
}

function initBarba() {
	if (!document.querySelector('[data-barba="container"]')) {
		return;
	}

	barba.hooks.beforeLeave(async (data) => {
		pauseHistoryScroll(true);
		closeCart();
		await closeMenu(false);
		await barba.cache.get(data.next.url.href)?.request;
		await capturePage();
	});

	barba.hooks.afterLeave(() => {
		ScrollTrigger.getAll()
			.filter((st) => !PERSISTENT_TRIGGERS.includes(st.vars.id))
			.forEach((st) => st.kill());
		scrollToTop();
	});

	barba.hooks.beforeEnter(({ next }) => {
		syncBody(next.html);
	});

	barba.hooks.after((data) => {
		ScrollTrigger.refresh();
		scrollAfterEnter(data);
		endPageTransition();
		pauseHistoryScroll(false);
	});

	barba.use(barbaPrefetch);
	barba.init({
		preventRunning: true,
		timeout: 15000,
		prevent: preventBarba,
		transitions: [pageTransition],
		views: [home, negozio, testo, kit, storia, scuola],
	});
}

document.addEventListener('DOMContentLoaded', () => {
	const lenis = initSmoothScroll();
	initHistoryScroll(lenis);
	initPreloader(lenis);
	initMenu();
	initCart();
	initShop();
	initSamePageLinks();
	initBarba();
});

window.addEventListener('load', () => ScrollTrigger.refresh());
