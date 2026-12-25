/* Care2X charts/records modal (2026-12-23): in-page <dialog> replacement
   for getinfo() popup window on admission data. Dialog is attached to the
   top window document (same origin) so it can use nearly the whole browser
   viewport, not just the CONTENTS frame. Falls back to own document, then
   to a popup window where <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null, hostWin = window, openedAt = 0, openTimer = null, downOnBackdrop = false;

	function host() {
		try {
			if (window.top && window.top.document && window.top.document.body) return window.top;
		} catch (e) {}
		return window;
	}

	function ensureStyle(doc) {
		/* Style lives in the top document and outlives CONTENTS frame
		   reloads: always refresh its text so a newer copy of this
		   script replaces stale CSS instead of early-returning. */
		var st = doc.getElementById('care2x-charts-modal-style');
		var isNew = !st;
		if (isNew) {
			st = doc.createElement('style');
			st.id = 'care2x-charts-modal-style';
		}
		st.textContent =
			'dialog.care2x-charts-modal{border:1px solid rgba(13,92,99,.28);border-radius:16px;padding:10px;' +
			'background:rgba(255,255,255,.78);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);' +
			'box-shadow:0 18px 50px rgba(0,0,0,.35);width:calc(100vw - 24px);height:calc(100vh - 24px);' +
			'max-width:none;max-height:none;box-sizing:border-box}' +
			'dialog.care2x-charts-modal::backdrop{background:rgba(20,30,40,.35);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}' +
			/* DRG composite only (2026-12-25): 20% opaque frosted
			   shell, registration-card recipe (blur+saturate),
			   clear backdrop; inner cards stay opaque. */
			'dialog.care2x-charts-modal.care2x-drg-frosted{background:rgba(255,255,255,.20);backdrop-filter:blur(10px) saturate(1.15);-webkit-backdrop-filter:blur(10px) saturate(1.15);border:1px solid rgba(255,255,255,.55);box-shadow:0 8px 32px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.65)}' +
			'dialog.care2x-charts-modal.care2x-drg-frosted::backdrop{background:transparent;backdrop-filter:none;-webkit-backdrop-filter:none}' +
			'dialog.care2x-charts-modal.care2x-drg-frosted .care2x-charts-modal-title{background:rgba(255,255,255,.65);border-radius:999px;padding:3px 12px}' +
			'dialog.care2x-charts-modal.care2x-drg-frosted .care2x-charts-modal-close{background:rgba(255,255,255,.65);border-radius:999px;width:32px;height:32px}' +
			'.care2x-charts-modal-wrap{display:flex;flex-direction:column;height:100%}' +
			'.care2x-charts-modal-bar{display:flex;align-items:center;gap:10px;padding:2px 4px 8px}' +
			'.care2x-charts-modal-title{font:600 15px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:rgba(13,92,99,.95);margin-right:auto}' +
			'.care2x-charts-modal-close{border:none;background:transparent;font-size:22px;line-height:1;cursor:pointer;color:rgba(13,92,99,.8)}' +
			'.care2x-charts-modal-frame{display:block;flex:1 1 auto;width:100%;min-height:0;border:none;background:transparent;border-radius:10px}';
		if (isNew) doc.head.appendChild(st);
	}

	function ensureDialog() {
		if (dialog && dialog.isConnected) { ensureStyle(dialog.ownerDocument); return dialog; }
		hostWin = host();
		var doc = hostWin.document;
		ensureStyle(doc);
		dialog = doc.createElement('dialog');
		dialog.className = 'care2x-charts-modal';
		dialog.id = 'care2x-charts-modal';
		dialog.setAttribute('aria-label', 'Charts and records');
		dialog.innerHTML =
			'<div class="care2x-charts-modal-wrap">' +
			'<div class="care2x-charts-modal-bar">' +
			'<span class="care2x-charts-modal-title"></span>' +
			'<button type="button" class="care2x-charts-modal-close" aria-label="Close">&times;</button>' +
			'</div>' +
			'<iframe class="care2x-charts-modal-frame" title="Charts and records"></iframe>' +
			'</div>';
		var stale = doc.querySelectorAll('#care2x-charts-modal');
		for (var i = 0; i < stale.length; i++) { try { stale[i].close(); } catch (e) {} stale[i].remove(); }
		doc.body.appendChild(dialog);
		dialog.querySelector('.care2x-charts-modal-close')
			.addEventListener('click', function () {
				/* Ignore the tail of the click/Enter that opened the modal
				   (e.g. confirming Transfer) landing on the focused close
				   button and closing it again instantly — page just flashes. */
				if (Date.now() - openedAt < 600) return;
				window.care2xCloseChartsModal();
			});
		dialog.addEventListener('pointerdown', function (e) {
			downOnBackdrop = (e.target === dialog);
		});
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog && downOnBackdrop && Date.now() - openedAt >= 600) {
				window.care2xCloseChartsModal();
			}
			downOnBackdrop = false;
		});
		return dialog;
	}

	window.care2xCloseChartsModal = function () {
		if (openTimer) { clearTimeout(openTimer); openTimer = null; }
		if (dialog && dialog.open) dialog.close();
	};

	window.care2xOpenChartsModal = function (url, title, size) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'chartsrecords', 'menubar=no,resizable=yes,scrollbars=yes');
			return;
		}
		if (size === 'compact') {
			d.style.width = 'min(720px, calc(100vw - 24px))';
			d.style.height = 'min(660px, calc(100vh - 24px))';
		} else { d.style.width = ''; d.style.height = ''; }
		/* DRG composite: 20% opaque frosted shell (2026-12-25);
		   inner cards stay opaque, other charts modals keep
		   .78 frosted. */
		d.classList.toggle('care2x-drg-frosted', /drg-composite-start/.test(url));
		d.style.background = '';
		d.querySelector('.care2x-charts-modal-title').textContent = title || 'Charts and records';
		d.setAttribute('aria-label', title || 'Charts and records');
		var frame = d.querySelector('.care2x-charts-modal-frame');
		var openerWin = window;
		frame.onload = function () {
			try {
				frame.contentWindow.close = window.care2xCloseChartsModal;
				var d2=frame.contentDocument;if(d2&&!d2.getElementById('care2x-modal-fill')){var st2=d2.createElement('style');st2.id='care2x-modal-fill';st2.textContent='html{width:100%!important;max-width:none!important}body{width:auto!important;max-width:none!important;margin:8px!important;box-sizing:border-box}body>table,body>form,body>form>table,table{max-width:100%}body>table{width:100%!important}';d2.head.appendChild(st2);}
				try {
					Object.defineProperty(frame.contentWindow, 'opener',
						{ value: openerWin, configurable: true });
				} catch (e) {}
			} catch (e) {}
		};
		if (openTimer) { clearTimeout(openTimer); openTimer = null; }
		openedAt = Date.now();
		if (!d.open) d.showModal();
		frame.src = new URL(url, window.location.href).href;
	};
})();
