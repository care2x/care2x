/* Care2X DRG modal (2026-12-25): in-page <dialog> replacement for the
   DRG quicklist/search/related-codes popup windows. The DRG composite is a
   frameset (INTERN/ICD/OPS) inside the charts modal, so this dialog is
   attached to the top window document (same origin) and stacks above it at
   near-viewport size instead of being clipped to one composite frame.

   Return path: the calling frame is registered on the host window as
   __care2xDrgReturn before the iframe loads, because the save-ok pages run
   their "window.opener.location...; window.close()" script during parsing,
   before any iframe load event could inject an opener. Those pages resolve
   window.opener || top.__care2xDrgReturn and close via
   top.__care2xDrgClose() when present. On iframe load we also inject
   opener/close for the in-page Close buttons. Falls back to a popup window
   where <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null, hostWin = window, openedAt = 0, downOnBackdrop = false;

	function host() {
		try {
			if (window.top && window.top.document && window.top.document.body) return window.top;
		} catch (e) {}
		return window;
	}

	function ensureStyle(doc) {
		/* Style lives in the top document and outlives frame reloads:
		   always refresh its text so a newer copy of this script
		   replaces stale CSS instead of early-returning. */
		var st = doc.getElementById('care2x-drg-modal-style');
		var isNew = !st;
		if (isNew) {
			st = doc.createElement('style');
			st.id = 'care2x-drg-modal-style';
		}
		st.textContent =
			/* 20% opaque frosted shell (2026-12-25),
			   registration-card recipe (blur+saturate), clear
			   backdrop; inner card stays opaque. */
			'dialog.care2x-drg-modal{border:1px solid rgba(255,255,255,.55);border-radius:16px;padding:10px;' +
			'background:rgba(255,255,255,.20);backdrop-filter:blur(10px) saturate(1.15);-webkit-backdrop-filter:blur(10px) saturate(1.15);' +
			'box-shadow:0 8px 32px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.65);width:min(980px,calc(100vw - 24px));' +
			'height:min(760px,calc(100vh - 24px));max-width:none;max-height:none;box-sizing:border-box}' +
			'dialog.care2x-drg-modal::backdrop{background:transparent;backdrop-filter:none;-webkit-backdrop-filter:none}' +
			'.care2x-drg-modal-wrap{display:flex;flex-direction:column;height:100%}' +
			'.care2x-drg-modal-bar{display:flex;align-items:center;gap:10px;padding:2px 4px 8px}' +
			'.care2x-drg-modal-title{font:600 15px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:rgba(13,92,99,.95);margin-right:auto;background:rgba(255,255,255,.65);border-radius:999px;padding:3px 12px}' +
			'.care2x-drg-modal-close{border:none;background:rgba(255,255,255,.65);border-radius:999px;width:32px;height:32px;font-size:22px;line-height:1;cursor:pointer;color:rgba(13,92,99,.8)}' +
			'.care2x-drg-modal-frame{display:block;flex:1 1 auto;width:100%;min-height:0;border:none;background:transparent;border-radius:10px}' +
			/* In-page delete confirmation: native confirm() is
			   suppressed inside the modal dialog and read as a
			   dead X icon, so confirm in a small frosted dialog
			   with an opaque card and capsule buttons instead. */
			'dialog.care2x-drg-confirm{border:1px solid rgba(255,255,255,.55);border-radius:16px;padding:10px;background:rgba(255,255,255,.20);backdrop-filter:blur(10px) saturate(1.15);-webkit-backdrop-filter:blur(10px) saturate(1.15);box-shadow:0 8px 32px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.65);width:min(420px,calc(100vw - 24px));box-sizing:border-box}' +
			'dialog.care2x-drg-confirm::backdrop{background:transparent;backdrop-filter:none;-webkit-backdrop-filter:none}' +
			'.care2x-drg-confirm-card{background:#fff;border:1px solid rgba(13,92,99,.35);border-radius:14px;box-shadow:0 8px 24px rgba(0,0,0,.12);padding:16px;font:14px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:#123}' +
			'.care2x-drg-confirm-msg{margin:0 0 14px;line-height:1.45}' +
			'.care2x-drg-confirm-row{display:flex;gap:8px;justify-content:flex-end}' +
			'.care2x-drg-confirm-btn{border:1px solid rgba(13,92,99,.35);border-radius:999px;padding:6px 18px;background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(220,240,238,.9));color:rgba(13,92,99,.95);font:600 13px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;cursor:pointer}' +
			'.care2x-drg-confirm-btn.care2x-drg-confirm-danger{background:linear-gradient(180deg,rgba(13,92,99,.92),rgba(13,92,99,.78));color:#fff}';
		if (isNew) doc.head.appendChild(st);
	}

	function closeDialog() {
		if (dialog && dialog.open) dialog.close();
		try {
			if (hostWin.__care2xDrgReturn === window) delete hostWin.__care2xDrgReturn;
			if (hostWin.__care2xDrgClose === closeDialog) delete hostWin.__care2xDrgClose;
		} catch (e) {}
	}

	function ensureDialog() {
		if (dialog && dialog.isConnected) { ensureStyle(dialog.ownerDocument); return dialog; }
		hostWin = host();
		var doc = hostWin.document;
		ensureStyle(doc);
		dialog = doc.createElement('dialog');
		dialog.className = 'care2x-drg-modal';
		dialog.id = 'care2x-drg-modal';
		dialog.setAttribute('aria-label', 'DRG');
		dialog.innerHTML =
			'<div class="care2x-drg-modal-wrap">' +
			'<div class="care2x-drg-modal-bar">' +
			'<span class="care2x-drg-modal-title"></span>' +
			'<button type="button" class="care2x-drg-modal-close" aria-label="Close">&times;</button>' +
			'</div>' +
			'<iframe class="care2x-drg-modal-frame" title="DRG"></iframe>' +
			'</div>';
		var stale = doc.querySelectorAll('#care2x-drg-modal');
		for (var i = 0; i < stale.length; i++) { try { stale[i].close(); } catch (e) {} stale[i].remove(); }
		doc.body.appendChild(dialog);
		dialog.querySelector('.care2x-drg-modal-close')
			.addEventListener('click', function () {
				if (Date.now() - openedAt < 600) return;
				closeDialog();
			});
		dialog.addEventListener('pointerdown', function (e) {
			downOnBackdrop = (e.target === dialog);
		});
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog && downOnBackdrop && Date.now() - openedAt >= 600) {
				closeDialog();
			}
			downOnBackdrop = false;
		});
		return dialog;
	}

	window.care2xCloseDrgModal = closeDialog;

	window.care2xOpenDrgModal = function (url, title, size) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'drgwin', 'width=900,height=700,menubar=no,resizable=yes,scrollbars=yes');
			return;
		}
		if (size === 'max') {
			d.style.width = 'calc(100vw - 24px)';
			d.style.height = 'calc(100vh - 24px)';
		} else { d.style.width = ''; d.style.height = ''; }
		d.querySelector('.care2x-drg-modal-title').textContent = title || 'DRG';
		d.setAttribute('aria-label', title || 'DRG');
		var frame = d.querySelector('.care2x-drg-modal-frame');
		var openerWin = window;
		/* Register the return target before loading: save-ok scripts run
		   during parsing, before the load event below. */
		try {
			hostWin.__care2xDrgReturn = openerWin;
			hostWin.__care2xDrgClose = closeDialog;
		} catch (e) {}
		frame.onload = function () {
			try {
				frame.contentWindow.close = closeDialog;
				var d2 = frame.contentDocument;
				/* In-page Close/Cancel duplicates the modal X: hide it
				   only in modal; popup fallback keeps its Close. */
				if (d2 && d2.documentElement) d2.documentElement.className += ' care2x-in-modal';
				if (d2 && !d2.getElementById('care2x-modal-fill')) {
					var st2 = d2.createElement('style');
					st2.id = 'care2x-modal-fill';
					st2.textContent = 'html{width:100%!important;max-width:none!important}body{width:auto!important;max-width:none!important;margin:8px!important;box-sizing:border-box}table{max-width:100%}.care2x-modal-hide{display:none!important}';
					d2.head.appendChild(st2);
				}
				try {
					Object.defineProperty(frame.contentWindow, 'opener',
						{ value: openerWin, configurable: true });
				} catch (e) {}
			} catch (e) {}
		};
		openedAt = Date.now();
		try {
			if (!d.open) d.showModal();
		} catch (e) {
			/* Dialog already open/invalid state must not read as a
			   dead button: fall back to a popup window. */
			window.open(url, 'drgwin', 'width=900,height=700,menubar=no,resizable=yes,scrollbars=yes');
			return;
		}
		frame.src = new URL(url, window.location.href).href;
	};
	/* In-page confirmation replacing native confirm(), which is
	   suppressed inside the modal dialog (dead-button symptom).
	   onOk runs only when the danger button is clicked. */
	window.care2xDrgConfirm = function (message, okLabel, cancelLabel, onOk) {
		var hw = host();
		var doc = hw.document;
		ensureStyle(doc);
		var old = doc.querySelectorAll('#care2x-drg-confirm');
		for (var i = 0; i < old.length; i++) { try { old[i].close(); } catch (e) {} old[i].remove(); }
		var d = doc.createElement('dialog');
		d.className = 'care2x-drg-confirm';
		d.id = 'care2x-drg-confirm';
		d.innerHTML =
			'<div class="care2x-drg-confirm-card">' +
			'<p class="care2x-drg-confirm-msg"></p>' +
			'<div class="care2x-drg-confirm-row">' +
			'<button type="button" class="care2x-drg-confirm-btn care2x-drg-confirm-cancel"></button>' +
			'<button type="button" class="care2x-drg-confirm-btn care2x-drg-confirm-danger"></button>' +
			'</div></div>';
		d.querySelector('.care2x-drg-confirm-msg').textContent = message || '';
		var cancelBtn = d.querySelector('.care2x-drg-confirm-cancel');
		var okBtn = d.querySelector('.care2x-drg-confirm-danger');
		cancelBtn.textContent = cancelLabel || 'Cancel';
		okBtn.textContent = okLabel || 'Delete';
		cancelBtn.addEventListener('click', function () { d.close(); });
		okBtn.addEventListener('click', function () {
			d.close();
			if (typeof onOk === 'function') onOk();
		});
		d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
		doc.body.appendChild(d);
		if (typeof d.showModal === 'function') {
			try { d.showModal(); return; } catch (e) {}
		}
		/* No <dialog> support: native confirm is the only fallback. */
		d.remove();
		if (window.confirm(message)) onOk();
	};
})();
