/* Care2X barcode modal (2026-12-23): in-page <dialog> replacement for
   makeBarcodeLabel()/makeWristBands() popup windows. The label /
   wristband page loads in an iframe; the Print button (and clicking
   the label image, as before) prints only the iframe document.
   Falls back to a popup window where <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null;

	function ensureStyle() {
		/* Always rewrite: the style element lives in the top document and
		   outlives frame reloads, so an early return would keep stale CSS
		   after an update (same bug fixed in charts/DRG modals 2026-12-25). */
		var st = document.getElementById('care2x-barcode-modal-style');
		if (!st) {
			st = document.createElement('style');
			st.id = 'care2x-barcode-modal-style';
		}
		st.textContent =
			'dialog.care2x-barcode-modal{border:1px solid rgba(13,92,99,.28);border-radius:16px;padding:10px;' +
			'background:rgba(255,255,255,.72);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);' +
			'box-shadow:0 18px 50px rgba(0,0,0,.35);max-width:min(920px,96vw);max-height:94vh}' +
			'dialog.care2x-barcode-modal::backdrop{background:rgba(20,30,40,.35);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}' +
			'.care2x-barcode-modal-bar{display:flex;align-items:center;gap:10px;padding:2px 4px 8px}' +
			'.care2x-barcode-modal-title{font:600 15px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:rgba(13,92,99,.95);margin-right:auto}' +
			'.care2x-barcode-modal-print{border:1px solid rgba(13,92,99,.35);border-radius:999px;padding:5px 16px;' +
			'background:rgba(13,92,99,.12);color:rgba(13,92,99,.95);cursor:pointer;font:600 13px -apple-system,"SF Pro Text",Inter,"Segoe UI",Roboto,Helvetica,Arial,sans-serif}' +
			'.care2x-barcode-modal-print:hover{background:rgba(13,92,99,.22)}' +
			'.care2x-barcode-modal-close{border:none;background:transparent;font-size:22px;line-height:1;cursor:pointer;color:rgba(13,92,99,.8)}' +
			'.care2x-barcode-modal-frame{display:block;width:min(880px,92vw);height:min(640px,82vh);border:none;background:#fff;border-radius:10px}';
		if (!st.parentNode) document.head.appendChild(st);
	}

	function ensureDialog() {
		ensureStyle();
		if (dialog) return dialog;
		dialog = document.createElement('dialog');
		dialog.className = 'care2x-barcode-modal';
		dialog.setAttribute('aria-label', 'Barcode');
		dialog.innerHTML =
			'<div class="care2x-barcode-modal-bar">' +
			'<span class="care2x-barcode-modal-title"></span>' +
			'<button type="button" class="care2x-barcode-modal-print">Print</button>' +
			'<button type="button" class="care2x-barcode-modal-close" aria-label="Close">&times;</button>' +
			'</div>' +
			'<iframe class="care2x-barcode-modal-frame" title="Barcode"></iframe>';
		document.body.appendChild(dialog);
		dialog.querySelector('.care2x-barcode-modal-close')
			.addEventListener('click', window.care2xCloseBarcodeModal);
		dialog.querySelector('.care2x-barcode-modal-print')
			.addEventListener('click', function () {
				var frame = dialog.querySelector('.care2x-barcode-modal-frame');
				try { frame.contentWindow.focus(); frame.contentWindow.print(); } catch (e) {}
			});
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) window.care2xCloseBarcodeModal();
		});
		return dialog;
	}

	window.care2xCloseBarcodeModal = function () {
		if (dialog && dialog.open) dialog.close();
	};

	window.care2xOpenBarcodeModal = function (url, title) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'bclabel', 'menubar=no,resizable=yes,scrollbars=yes');
			return;
		}
		d.querySelector('.care2x-barcode-modal-title').textContent = title || 'Barcode';
		d.setAttribute('aria-label', title || 'Barcode');
		d.querySelector('.care2x-barcode-modal-frame').src = url;
		if (!d.open) d.showModal();
	};
})();
