import { gsap } from 'gsap';

/**
 * Carrello via AJAX in tutte le pagine (init una volta, click delegati):
 * bottoni `+` delle card, modulo della pagina prodotto, kit in home,
 * barra d'acquisto su mobile, +/− e Rimuovi nel pannello carrello.
 * Senza JS i moduli e i link funzionano lo stesso (POST / link di WooCommerce).
 */
const endpoint = (name) =>
	(window.wc_add_to_cart_params?.wc_ajax_url || '/?wc-ajax=%%endpoint%%').replace('%%endpoint%%', name);

const added = () => window.perladetersiviTesti?.aggiunto || 'Aggiunto al carrello';

let live;
const announce = (text) => {
	if (!live) {
		live = document.createElement('p');
		live.className = 'sr-only';
		live.setAttribute('aria-live', 'polite');
		document.body.appendChild(live);
	}
	live.textContent = '';
	requestAnimationFrame(() => {
		live.textContent = text;
	});
};

function applyFragments(data) {
	if (!data?.fragments) {
		return;
	}
	if (window.jQuery) {
		window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
		return;
	}
	Object.entries(data.fragments).forEach(([selector, html]) => {
		document.querySelectorAll(selector).forEach((el) => {
			el.outerHTML = html;
		});
	});
}

async function post(name, body) {
	const response = await fetch(endpoint(name), { method: 'POST', body, credentials: 'same-origin' });
	return response.json();
}

function feedback(button, ok) {
	if (!button) {
		return;
	}
	const label = button.querySelector('[data-label]');
	if (label && ok) {
		label.dataset.orig = label.dataset.orig || label.textContent;
		label.textContent = added();
		setTimeout(() => {
			label.textContent = label.dataset.orig;
		}, 1800);
	}
	if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		gsap.fromTo(button, { scale: 0.92 }, { scale: 1, duration: 0.5, ease: 'back.out(3)' });
	}
}

async function addToCart(productId, quantity, button, name) {
	if (button?.getAttribute('aria-busy') === 'true') {
		return;
	}
	button?.setAttribute('aria-busy', 'true');

	const body = new FormData();
	body.append('product_id', productId);
	body.append('quantity', quantity);

	try {
		const data = await post('add_to_cart', body);
		if (data.error && data.product_url) {
			window.location.href = data.product_url;
			return;
		}
		applyFragments(data);
		feedback(button, true);
		announce(name ? `${added()}: ${name}` : added());
	} catch {
		window.location.href = button?.closest('form')?.action || window.location.href;
	} finally {
		button?.removeAttribute('aria-busy');
	}
}

async function setQuantity(item, qty) {
	const list = item.closest('[data-cart-list]');
	const key = item.dataset.cartKey;
	const body = new FormData();
	body.append('key', key);
	body.append('qty', qty);
	body.append('nonce', list?.dataset.nonce || '');

	item.setAttribute('aria-busy', 'true');
	try {
		const data = await post('perladetersivi_cart_qty', body);
		applyFragments(data);
	} catch {
		window.location.reload();
	}
	return key;
}

function restoreFocus(key, step) {
	requestAnimationFrame(() => {
		const target =
			document.querySelector(`[data-cart-key="${CSS.escape(key)}"] [data-cart-step="${step}"]`) ||
			document.querySelector('#carrello [data-cart-close]');
		target?.focus();
	});
}

export function initShop() {
	document.addEventListener('click', (event) => {
		const quick = event.target.closest('button[data-add-to-cart][data-product-id]');
		if (quick) {
			event.preventDefault();
			addToCart(quick.dataset.productId, 1, quick, quick.dataset.productName);
			return;
		}

		const sticky = event.target.closest('[data-sticky-submit]');
		if (sticky) {
			document.querySelector('form[data-product-form]')?.requestSubmit();
			feedback(sticky, true);
			return;
		}

		const step = event.target.closest('[data-cart-step]');
		if (step) {
			const item = step.closest('[data-cart-key]');
			const qty = Math.max(0, Math.min(99, Number(item.dataset.qty) + Number(step.dataset.cartStep)));
			setQuantity(item, qty).then((key) => restoreFocus(key, step.dataset.cartStep));
			return;
		}

		const remove = event.target.closest('[data-cart-rm]');
		if (remove) {
			event.preventDefault();
			setQuantity(remove.closest('[data-cart-key]'), 0).then((key) => restoreFocus(key, ''));
		}
	});

	document.addEventListener('submit', (event) => {
		const form = event.target.closest('form[data-product-form], form[data-kit-form]:not([data-kit-demo])');
		if (!form) {
			return;
		}
		const button = form.querySelector('[type="submit"]');
		const id = button?.dataset.productId || form.querySelector('[name="add-to-cart"]')?.value;
		if (!id) {
			return;
		}
		event.preventDefault();
		const qty = Math.max(1, Math.min(99, Number(form.querySelector('[name="quantity"]')?.value) || 1));
		addToCart(id, qty, button, form.dataset.productName);
	});
}
