/* Care2X help modal (2026-12-23): in-page <dialog> replacement for
   gethelp() popup windows. Help router (index + info frames) loads
   in an iframe inside the dialog, so help navigation works as
   before. Falls back to a popup where <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null;

	function ensureStyle() {
		/* Always rewrite: the style element lives in the top document and
		   outlives frame reloads, so an early return would keep stale CSS
		   after an update (same bug fixed in charts/DRG modals 2026-12-25). */
		var st = document.getElementById('care2x-help-modal-style');
		if (!st) {
			st = document.createElement('style');
			st.id = 'care2x-help-modal-style';
		}
		st.textContent =
			'dialog.care2x-help-modal{border:1px solid rgba(13,92,99,.28);border-radius:16px;padding:10px;' +
			'background:rgba(255,255,255,.72);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);' +
			'box-shadow:0 18px 50px rgba(0,0,0,.35);max-width:min(860px,96vw);max-height:94vh}' +
			'dialog.care2x-help-modal::backdrop{background:rgba(20,30,40,.35);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}' +
			'.care2x-help-modal-frame{display:block;width:min(820px,92vw);height:min(620px,86vh);border:none;background:#fff;border-radius:10px}' +
			'.care2x-help-modal-close{position:absolute;top:6px;right:10px;border:none;background:transparent;' +
			'font-size:22px;line-height:1;cursor:pointer;color:rgba(13,92,99,.8);z-index:1}';
		if (!st.parentNode) document.head.appendChild(st);
	}

	function ensureDialog() {
		ensureStyle();
		if (dialog) return dialog;
		dialog = document.createElement('dialog');
		dialog.className = 'care2x-help-modal';
		dialog.setAttribute('aria-label', 'Help');
		dialog.innerHTML =
			'<button type="button" class="care2x-help-modal-close" aria-label="Close">&times;</button>' +
			'<iframe class="care2x-help-modal-frame" title="Help"></iframe>';
		document.body.appendChild(dialog);
		dialog.querySelector('.care2x-help-modal-close')
			.addEventListener('click', window.care2xCloseHelpModal);
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) window.care2xCloseHelpModal();
		});
		return dialog;
	}

	window.care2xCloseHelpModal = function () {
		if (dialog && dialog.open) dialog.close();
	};

	window.care2xOpenHelpModal = function (url) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'helpwin', 'width=790,height=540,menubar=no,resizable=yes,scrollbars=yes');
			return;
		}
		d.querySelector('.care2x-help-modal-frame').src = url;
		if (!d.open) d.showModal();
	};
})();
