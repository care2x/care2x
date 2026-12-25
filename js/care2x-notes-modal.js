/* Care2X notes-details modal (2026-12-23): in-page <dialog> replacement
   for popNotesDetails() popup window. show_notes_details.php loads in an
   iframe; its Close button (window.close) is shimmed to close the dialog.
   Falls back to a popup window where <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null;

	function ensureStyle() {
		/* Always rewrite: the style element lives in the top document and
		   outlives frame reloads, so an early return would keep stale CSS
		   after an update (same bug fixed in charts/DRG modals 2026-12-25). */
		var st = document.getElementById('care2x-notes-modal-style');
		if (!st) {
			st = document.createElement('style');
			st.id = 'care2x-notes-modal-style';
		}
		st.textContent =
			'dialog.care2x-notes-modal{border:1px solid rgba(13,92,99,.28);border-radius:16px;padding:10px;' +
			'background:rgba(255,255,255,.72);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);' +
			'box-shadow:0 18px 50px rgba(0,0,0,.35);max-width:min(640px,96vw);max-height:94vh}' +
			'dialog.care2x-notes-modal::backdrop{background:rgba(20,30,40,.35);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}' +
			'.care2x-notes-modal-bar{display:flex;align-items:center;gap:10px;padding:2px 4px 8px}' +
			'.care2x-notes-modal-title{font:600 15px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:rgba(13,92,99,.95);margin-right:auto}' +
			'.care2x-notes-modal-close{border:none;background:transparent;font-size:22px;line-height:1;cursor:pointer;color:rgba(13,92,99,.8)}' +
			'.care2x-notes-modal-frame{display:block;width:min(600px,92vw);height:min(560px,82vh);border:none;background:transparent;border-radius:10px}';
		if (!st.parentNode) document.head.appendChild(st);
	}

	function ensureDialog() {
		ensureStyle();
		if (dialog) return dialog;
		dialog = document.createElement('dialog');
		dialog.className = 'care2x-notes-modal';
		dialog.setAttribute('aria-label', 'Notes details');
		dialog.innerHTML =
			'<div class="care2x-notes-modal-bar">' +
			'<span class="care2x-notes-modal-title"></span>' +
			'<button type="button" class="care2x-notes-modal-close" aria-label="Close">&times;</button>' +
			'</div>' +
			'<iframe class="care2x-notes-modal-frame" title="Notes details"></iframe>';
		document.body.appendChild(dialog);
		dialog.querySelector('.care2x-notes-modal-close')
			.addEventListener('click', window.care2xCloseNotesModal);
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) window.care2xCloseNotesModal();
		});
		return dialog;
	}

	window.care2xCloseNotesModal = function () {
		if (dialog && dialog.open) dialog.close();
	};

	window.care2xOpenNotesModal = function (url, title) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'histwin', 'menubar=no,width=400,height=550,resizable=yes,scrollbars=yes');
			return;
		}
		d.querySelector('.care2x-notes-modal-title').textContent = title || 'Notes details';
		d.setAttribute('aria-label', title || 'Notes details');
		var frame = d.querySelector('.care2x-notes-modal-frame');
		frame.onload = function () {
			try { frame.contentWindow.close = window.care2xCloseNotesModal; } catch (e) {}
		};
		frame.src = url;
		if (!d.open) d.showModal();
	};
})();
