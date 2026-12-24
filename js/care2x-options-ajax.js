/* Care2X person/admission options AJAX (2026-12-23): option menu /
   Enter-new-record clicks load only the contents card
   (show_*.php?care2x_ajax=1 fragment from gui_show.php), pushState
   keeps URL + Back/Forward working. Plain links remain the fallback:
   no JS, modifier-click, fetch failure, or a non-fragment response
   (e.g. session expired -> login page) all navigate normally.
   GET only; entry forms still POST normally with their CSRF field.
   Notes & Reports, Admission Data, DB history and PDF keep their own
   routes (notes has its own AJAX menu) and are not intercepted. */
(function () {
	'use strict';
	if (!window.fetch || !window.history || !history.pushState) return;

	var current = null; /* AbortController of in-flight load */

	function card() {
		return document.querySelector('.care2x-notes-result-card');
	}

	function formDirty() {
		var fields = document.querySelectorAll(
			'.care2x-notes-result-card textarea, .care2x-notes-result-card input[type="text"]');
		for (var i = 0; i < fields.length; i++) {
			if (fields[i].value !== fields[i].defaultValue) return true;
		}
		return false;
	}

	/* Re-execute fragment scripts IN ORDER: external scripts (e.g. the
	   jscalendar libs echoed by gui_input_show_*.php) must finish loading
	   before the inline Calendar.setup({...}) that follows them runs.
	   Inserting them all at once ran the inline setup first, Calendar was
	   undefined, and the date picker never attached (prescriptions etc.). */
	function runScripts(root) {
		var scripts = Array.prototype.slice.call(root.querySelectorAll('script'));
		var chain = Promise.resolve();
		scripts.forEach(function (old) {
			chain = chain.then(function () {
				return new Promise(function (resolve) {
					var s = document.createElement('script');
					for (var j = 0; j < old.attributes.length; j++) {
						s.setAttribute(old.attributes[j].name, old.attributes[j].value);
					}
					s.textContent = old.textContent;
					if (s.src) { s.onload = resolve; s.onerror = resolve; }
					old.parentNode.replaceChild(s, old);
					if (!s.src) resolve();
				});
			});
		});
		return chain;
	}

	function markActive(url) {
		var page = '';
		try { page = new URL(url, location.href).pathname.split('/').pop(); } catch (e) {}
		var links = document.querySelectorAll('.care2x-notes-menu a.care2x-option-ajax-link');
		for (var i = 0; i < links.length; i++) {
			var href = links[i].getAttribute('href') || '';
			var on = page !== '' && href.split('?')[0].split('/').pop() === page;
			links[i].classList.toggle('care2x-option-active', on);
			if (on) links[i].setAttribute('aria-current', 'true');
			else links[i].removeAttribute('aria-current');
		}
	}

	function load(url, push, fallback) {
		var target = card();
		if (!target) { location.href = url; return; }
		if (current) current.abort();
		current = window.AbortController ? new AbortController() : null;

		var fetchUrl = url + (url.indexOf('?') === -1 ? '?' : '&') + 'care2x_ajax=1';
		target.classList.add('care2x-notes-loading');
		target.setAttribute('aria-busy', 'true');

		fetch(fetchUrl, {
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
			signal: current ? current.signal : undefined
		}).then(function (r) {
			if (!r.ok) throw new Error('HTTP ' + r.status);
			return r.text();
		}).then(function (html) {
			var doc = new DOMParser().parseFromString(html, 'text/html');
			var frag = doc.querySelector('.care2x-option-ajax-fragment');
			if (!frag) throw new Error('not a fragment'); /* login page etc. */
			target.innerHTML = frag.innerHTML;
			runScripts(target);
			target.classList.remove('care2x-notes-loading');
			target.removeAttribute('aria-busy');
			markActive(url);
			if (push) history.pushState({ care2xOption: true }, '', url);
			current = null;
		}).catch(function (err) {
			if (err && err.name === 'AbortError') return;
			if (fallback !== false) location.href = url; /* normal-link fallback */
			else { target.classList.remove('care2x-notes-loading'); target.removeAttribute('aria-busy'); current = null; }
		});
	}

	document.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 ||
			e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
		var a = e.target.closest ? e.target.closest('a.care2x-option-ajax-link') : null;
		if (!a || !a.getAttribute('href')) return;
		if (formDirty() && !window.confirm('Discard unsaved changes?')) {
			e.preventDefault();
			return;
		}
		e.preventDefault();
		load(a.href, true);
	});

	window.addEventListener('popstate', function () {
		/* Only reload the card when the restored URL is an option page;
		   Back to the plain registration page reloads normally. */
		if (card() && /\/show_[a-z_]+\.php$/.test(location.pathname)) {
			load(location.href, false);
		} else if (card() && document.querySelector('.care2x-option-active')) {
			location.reload();
		}
	});

	/* This script is included in <head> (header.tpl JavaScript block),
	   so it runs before the body/menu exist: anything touching the DOM
	   at startup must wait for DOMContentLoaded. Click/popstate
	   listeners above are fine registered early. */
	function init() {
		/* Mark the current option on full page loads too. */
		markActive(location.href);

		/* Default selected option (Appointments, first in the person
		   registration menu): on the registration page the contents card
		   starts empty, so load it straight away and mark it selected.
		   No pushState - the registration URL stays; a failed load just
		   leaves the empty card instead of navigating away. */
		var def = document.querySelector('.care2x-notes-menu a[data-care2x-default-option]');
		var emptyCard = card();
		if (def && emptyCard && !emptyCard.innerHTML.trim()) {
			markActive(def.href);
			load(def.href, false, false);
		}
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
