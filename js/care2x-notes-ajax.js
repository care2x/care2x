/* Care2X Notes & Reports AJAX (2026-12-23): menu / Enter-new-record clicks
   load only the contents card (show_notes.php?care2x_ajax=1 fragment),
   pushState keeps URL + Back/Forward working. Plain links remain the
   fallback: no JS, modifier-click, fetch failure, or a non-fragment
   response (e.g. session expired -> login page) all navigate normally.
   GET only; the entry form still POSTs normally with its CSRF field. */
(function () {
	'use strict';
	if (!window.fetch || !window.history || !history.pushState) return;

	var current = null; /* AbortController of in-flight load */

	function card() {
		return document.querySelector('.care2x-notes-result-card');
	}

	function formDirty() {
		var ta = document.querySelector('.care2x-notes-result-card textarea[name="notes"]');
		return !!(ta && ta.value.replace(/\s+/g, ''));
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
		var typeNr = null;
		try { typeNr = new URL(url, location.href).searchParams.get('type_nr'); } catch (e) {}
		var links = document.querySelectorAll('.care2x-notes-menu a.care2x-notes-ajax-link');
		for (var i = 0; i < links.length; i++) {
			var on = typeNr !== null && links[i].getAttribute('data-type-nr') === typeNr;
			links[i].classList.toggle('care2x-notes-active', on);
			if (on) links[i].setAttribute('aria-current', 'true');
			else links[i].removeAttribute('aria-current');
		}
	}

	function load(url, push) {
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
			var frag = doc.querySelector('.care2x-notes-ajax-fragment');
			if (!frag) throw new Error('not a fragment'); /* login page etc. */
			target.innerHTML = frag.innerHTML;
			runScripts(target);
			target.classList.remove('care2x-notes-loading');
			target.removeAttribute('aria-busy');
			markActive(url);
			if (push) history.pushState({ care2xNotes: true }, '', url);
			current = null;
		}).catch(function (err) {
			if (err && err.name === 'AbortError') return;
			location.href = url; /* normal-link fallback */
		});
	}

	document.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 ||
			e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
		var a = e.target.closest ? e.target.closest('a.care2x-notes-ajax-link') : null;
		if (!a || !a.getAttribute('href')) return;
		if (formDirty() && !window.confirm('Discard the unsaved note?')) {
			e.preventDefault();
			return;
		}
		e.preventDefault();
		load(a.href, true);
	});

	window.addEventListener('popstate', function () {
		if (document.querySelector('.care2x-notes-result-card')) {
			load(location.href, false);
		}
	});
})();
