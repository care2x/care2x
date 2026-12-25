/* Care2X v4: invisible grip on the menu frame edge to drag-resize
   the menu/CONTENTS frameset border. Width persists (localStorage +
   cookie; index.php reads the cookie so reloads start at the saved
   width). Double-click resets to the configured default. */
(function () {
	'use strict';
	if (window.top === window || !window.frameElement) return;
	/* Nearest ancestor frameset with cols (RTL nests the menu frame). */
	var frameset = window.frameElement.parentNode;
	while (frameset && !(frameset.tagName === 'FRAMESET' && frameset.getAttribute('cols'))) {
		frameset = frameset.parentNode;
	}
	if (!frameset) return;

	var MIN = 80, MAX = 520, KEY = 'care2xMenuWidth';
	var cols = frameset.getAttribute('cols') || '';
	var rtl = /^\s*\*/.test(cols);
	var defaultWidth = parseInt(rtl ? cols.split(',')[1] : cols.split(',')[0], 10);
	if (!defaultWidth || defaultWidth < MIN) defaultWidth = 150;

	function clamp(w) {
		var room = window.top.innerWidth - 320; /* keep CONTENTS usable */
		return Math.max(MIN, Math.min(MAX, room > MIN ? room : MAX, Math.round(w)));
	}
	function apply(w) {
		w = clamp(w);
		frameset.setAttribute('cols', rtl ? '*,' + w : w + ',*');
		return w;
	}
	function persist(w) {
		try { localStorage.setItem(KEY, String(w)); } catch (e) {}
		document.cookie = 'care2x_menu_width=' + w + '; path=/; max-age=31536000; SameSite=Lax';
	}

	var saved = 0;
	try { saved = parseInt(localStorage.getItem(KEY), 10) || 0; } catch (e) {}
	if (saved) apply(saved);

	var grip = document.createElement('div');
	grip.setAttribute('role', 'separator');
	grip.setAttribute('aria-orientation', 'vertical');
	grip.setAttribute('aria-label', 'Resize menu');
	grip.title = 'Drag to resize menu (double-click to reset)';
	grip.tabIndex = 0;
	grip.style.cssText = 'position:fixed;top:0;bottom:0;width:12px;z-index:9999;' +
		(rtl ? 'left:0;' : 'right:0;') +
		'cursor:ew-resize;background:transparent;touch-action:none;outline:none;';
	grip.addEventListener('mouseenter', function () { grip.style.background = 'rgba(0,0,0,.08)'; });
	grip.addEventListener('mouseleave', function () { if (!dragging) grip.style.background = 'transparent'; });
	document.body.appendChild(grip);

	var dragging = false, overlays = [];

	function frameLeft(win) {
		try { return win.frameElement.getBoundingClientRect().left; } catch (e) { return 0; }
	}
	function onMove(e) {
		if (!dragging) return;
		var topX = e.clientX + frameLeft(e.view || window);
		apply(rtl ? window.top.innerWidth - topX : topX);
		e.preventDefault();
	}
	function onUp() {
		if (!dragging) return;
		dragging = false;
		grip.style.background = 'transparent';
		overlays.forEach(function (o) { if (o.parentNode) o.parentNode.removeChild(o); });
		overlays = [];
		[document, window.top.document].forEach(function (d) {
			d.removeEventListener('pointermove', onMove, true);
			d.removeEventListener('pointerup', onUp, true);
		});
		try {
			var c = window.top.frames.CONTENTS;
			if (c && c.document) {
				c.document.removeEventListener('pointermove', onMove, true);
				c.document.removeEventListener('pointerup', onUp, true);
			}
		} catch (e) {}
		persist(window.frameElement.getBoundingClientRect().width);
	}
	grip.addEventListener('pointerdown', function (e) {
		dragging = true;
		grip.style.background = 'rgba(0,0,0,.15)';
		/* Transparent overlays in both frames so the drag keeps
		   tracking when the pointer crosses into CONTENTS. */
		[window, window.top.frames.CONTENTS].forEach(function (win) {
			try {
				if (!win || !win.document || !win.document.body) return;
				var o = win.document.createElement('div');
				o.style.cssText = 'position:fixed;inset:0;z-index:2147483647;cursor:ew-resize;background:transparent;touch-action:none;';
				win.document.body.appendChild(o);
				overlays.push(o);
				win.document.addEventListener('pointermove', onMove, true);
				win.document.addEventListener('pointerup', onUp, true);
			} catch (err) {}
		});
		e.preventDefault();
	});
	grip.addEventListener('dblclick', function () {
		apply(defaultWidth);
		try { localStorage.removeItem(KEY); } catch (e) {}
		document.cookie = 'care2x_menu_width=; path=/; max-age=0; SameSite=Lax';
	});
	grip.addEventListener('keydown', function (e) {
		var step = (e.key === 'ArrowRight' ? 10 : e.key === 'ArrowLeft' ? -10 : 0);
		if (!step) return;
		var w = window.frameElement.getBoundingClientRect().width + (rtl ? -step : step);
		persist(apply(w));
		e.preventDefault();
	});
})();
