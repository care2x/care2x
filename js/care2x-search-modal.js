/* Care2X search modal (2026-12-23): in-page <dialog> replacement for
   popSearchWin popup windows. The search page (data_search.php) loads
   in an iframe inside the dialog; its setValue() writes back to
   window.parent.document (this page) and calls
   care2xCloseSearchModal(). Falls back to a popup window where
   <dialog> is unsupported. */
(function () {
	'use strict';
	var dialog = null;

	function ensureDialog() {
		if (dialog) return dialog;
		dialog = document.createElement('dialog');
		dialog.className = 'care2x-search-modal';
		dialog.setAttribute('aria-label', 'Search');
		dialog.innerHTML =
			'<button type="button" class="care2x-search-modal-close" aria-label="Close">&times;</button>' +
			'<iframe class="care2x-search-modal-frame" title="Search"></iframe>';
		document.body.appendChild(dialog);
		dialog.querySelector('.care2x-search-modal-close')
			.addEventListener('click', window.care2xCloseSearchModal);
		/* Backdrop click closes (clicks on the dialog element itself,
		   outside the iframe/button, land on the backdrop area). */
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) window.care2xCloseSearchModal();
		});
		return dialog;
	}

	window.care2xCloseSearchModal = function () {
		if (dialog && dialog.open) dialog.close();
	};

	window.care2xOpenSearchModal = function (url, width) {
		var d = ensureDialog();
		if (typeof d.showModal !== 'function') {
			window.open(url, 'wblabel', 'menubar=no,width=400,height=550,resizable=yes,scrollbars=yes');
			return;
		}
		if (width) d.style.width = 'min(' + width + 'px,94vw)'; else d.style.width = '';
		var frame = d.querySelector('.care2x-search-modal-frame');
		frame.onload = function () {
			try {
				/* Legacy popup pages expect window.opener + window.close() */
				frame.contentWindow.opener = window;
				frame.contentWindow.close = window.care2xCloseSearchModal;
			} catch (e) {}
		};
		frame.src = url;
		if (!d.open) d.showModal();
	};
})();
