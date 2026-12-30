// Book3D yardımcıları (config/book3d.php). Geometri CSS'tedir; burada yalnız iki iş yapılır:
// 1) Kapak yüklenince sırtın düz rengi kapağın sol kenarından alınır.
// 2) Kapak yüklenemezse kitap düz görünüme döner.
(function () {
	'use strict';
	function kitap(el) {
		return el && el.tagName === 'IMG' && el.closest ? el.closest('.book3d') : null;
	}
	function sirtRengi(img, k) {
		try {
			var tuval = document.createElement('canvas');
			tuval.width = 1; tuval.height = 16;
			var c = tuval.getContext('2d', { willReadFrequently: true });
			c.drawImage(img, 0, 0, Math.max(1, img.naturalWidth * 0.03), img.naturalHeight, 0, 0, 1, 16);
			var v = c.getImageData(0, 0, 1, 16).data, t = [0, 0, 0];
			for (var i = 0; i < v.length; i++) if (i % 4 < 3) t[i % 4] += v[i] / 16;
			k.style.setProperty('--b3-renk', 'rgb(' + t.map(Math.round).join(',') + ')');
		} catch (e) { /* görsel başka alan adından geldiyse sırt nötr kalır */ }
	}
	// load ve error olayları kabarcıklanmaz; yakalama evresinde dinlenir
	document.addEventListener('load', function (e) {
		var k = kitap(e.target);
		if (k && !k.classList.contains('book3d--duz')) sirtRengi(e.target, k);
	}, true);
	document.addEventListener('error', function (e) {
		var k = kitap(e.target);
		if (k) k.classList.add('book3d--duz');
	}, true);
})();
