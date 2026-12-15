/**
 * Moduli di richiesta (`form[data-richiesta]`, gestore in inc/forms.php):
 * validazione nel browser, invio con fetch (ajax=1 → JSON), esito nell'elemento di stato.
 * Senza JavaScript il modulo si invia normalmente e la pagina torna con ?richiesta=ok.
 *
 * - Con campi `.field` (B2B, recesso): errore sotto ogni campo (`data-msg-required`,
 *   `data-msg-email`, `data-msg-piva`, `data-msg-field`) e riepilogo `data-msg-invalid`.
 * - Senza (iscrizione): un solo messaggio (`data-msg-email`, `data-msg-privacy`).
 *
 * @param {Element} scope
 * @return {Function} cleanup
 */
export function initForms(scope) {
	const forms = [...scope.querySelectorAll('form[data-richiesta]')];
	const handlers = [];

	forms.forEach((form) => {
		const onSubmit = (event) => {
			event.preventDefault();
			if (form.dataset.sending) {
				return;
			}
			const valid = form.querySelector('.field') ? validateFields(form) : validateSimple(form);
			if (valid) {
				send(form);
			}
		};
		form.addEventListener('submit', onSubmit);
		handlers.push([form, onSubmit]);
	});

	return () => handlers.forEach(([form, fn]) => form.removeEventListener('submit', fn));
}

function statusOf(form) {
	return form.querySelector('[data-form-status], [role="status"]');
}

function setStatus(form, text, tone) {
	const status = statusOf(form);
	if (!status) {
		return;
	}
	status.dataset.tone = tone || '';
	status.textContent = text;
}

function validateSimple(form) {
	const email = form.querySelector('input[type=email]');
	const privacy = form.querySelector('input[name=privacy]');
	email?.setAttribute('aria-invalid', String(!email.checkValidity()));
	if (email && !email.checkValidity()) {
		setStatus(form, form.dataset.msgEmail, 'error');
		email.focus();
		return false;
	}
	if (privacy && !privacy.checked) {
		setStatus(form, form.dataset.msgPrivacy, 'error');
		privacy.focus();
		return false;
	}
	return true;
}

function fieldMessage(form, field, reason) {
	if (field.validity.valueMissing || reason === 'required') {
		return form.dataset.msgRequired;
	}
	if (field.type === 'email' || reason === 'email') {
		return form.dataset.msgEmail;
	}
	if (field.name === 'piva' && form.dataset.msgPiva) {
		return form.dataset.msgPiva;
	}
	return form.dataset.msgField;
}

function markField(form, field, bad, reason) {
	field.setAttribute('aria-invalid', String(bad));
	const holder = field.closest('.field');
	const label = holder ? null : field.closest('label');
	if (!holder && !label) {
		return;
	}
	const id = `${field.id || field.name}-err`;
	let msg = holder ? holder.querySelector('.field-error') : document.getElementById(id);
	if (bad && !msg) {
		msg = document.createElement('p');
		msg.className = holder ? 'field-error' : 'field-error -mt-3 sm:col-span-2';
		msg.id = id;
		if (holder) {
			holder.appendChild(msg);
		} else {
			label.after(msg);
		}
		field.setAttribute('aria-describedby', msg.id);
	}
	if (msg) {
		msg.textContent = bad ? fieldMessage(form, field, reason) : '';
	}
}

function validateFields(form) {
	let first = null;
	form.querySelectorAll('input:not([type=hidden]):not([name=sito_web]), select, textarea').forEach((field) => {
		const bad = !field.checkValidity();
		markField(form, field, bad);
		if (bad && !first) {
			first = field;
		}
	});
	if (first) {
		setStatus(form, form.dataset.msgInvalid || form.dataset.msgError, 'error');
		first.focus();
		return false;
	}
	return true;
}

async function send(form) {
	const button = form.querySelector('[type=submit]');
	const data = new FormData(form);
	data.append('ajax', '1');

	form.dataset.sending = '1';
	form.setAttribute('aria-busy', 'true');
	if (button) {
		button.disabled = true;
	}
	setStatus(form, form.dataset.msgSend, '');

	try {
		const response = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
		const json = await response.json().catch(() => ({}));
		if (response.ok && json.ok) {
			setStatus(form, form.dataset.msgOk, 'ok');
			form.reset();
			form.querySelectorAll('[aria-invalid]').forEach((el) => el.setAttribute('aria-invalid', 'false'));
			return;
		}
		const errors = json.errors || {};
		let first = null;
		Object.entries(errors).forEach(([name, reason]) => {
			const field = form.elements.namedItem(name);
			if (field instanceof Element) {
				markField(form, field, true, reason);
				first = first || field;
			}
		});
		setStatus(form, first ? form.dataset.msgInvalid || form.dataset.msgError : form.dataset.msgError, 'error');
		first?.focus();
	} catch {
		setStatus(form, form.dataset.msgError, 'error');
	} finally {
		delete form.dataset.sending;
		form.removeAttribute('aria-busy');
		if (button) {
			button.disabled = false;
		}
	}
}
