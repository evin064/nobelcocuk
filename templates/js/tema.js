/* Nobel Çocuk - masal dünyası etkileşimleri */
(function () {
	var azHareket = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Kaydırınca küçülen header
	var header = document.querySelector('.nc-header');
	if (header) {
		var headerKucuk = false;
		var headerGuncelle = function () {
			var y = window.pageYOffset || document.documentElement.scrollTop;
			if (!headerKucuk && y > 120) { headerKucuk = true; header.classList.add('is-kucuk'); }
			else if (headerKucuk && y < 40) { headerKucuk = false; header.classList.remove('is-kucuk'); }
		};
		window.addEventListener('scroll', headerGuncelle, { passive: true });
		headerGuncelle();
	}

	// Kurumsal menüde açık sayfayı işaretle
	var sayfaYolu = window.location.pathname.replace(/\/+$/, '');
	Array.prototype.forEach.call(document.querySelectorAll('.kurumsalMenu a, .kurumsal-link a'), function (a) {
		var yol = a.pathname.replace(/\/+$/, '');
		if (yol && (sayfaYolu === yol || sayfaYolu.indexOf(yol + '-') === 0))
			a.classList.add('is-active');
	});


	// Kaydırdıkça beliren içerik
	var hedefler = document.querySelectorAll('.nc-anasayfa .nc-baslik, .nc-anasayfa .nc-kategori, .nc-vitrin__giris, .nc-kitap, .nc-video__gorsel, .nc-video__metin, .nc-blog-kart, .nc-ortak');
	if (!azHareket && 'IntersectionObserver' in window) {
		var gozcu = new IntersectionObserver(function (girdiler) {
			girdiler.forEach(function (g) {
				if (!g.isIntersecting) return;
				g.target.classList.add('is-gorundu');
				gozcu.unobserve(g.target);
			});
		}, { rootMargin: '0px 0px -40px 0px' });

		Array.prototype.forEach.call(hedefler, function (el) {
			if (el.getBoundingClientRect().top < window.innerHeight) return;
			var li = el.closest('li');
			var sira = li && li.parentNode ? Array.prototype.indexOf.call(li.parentNode.children, li) % 6 : 0;
			el.style.setProperty('--nc-gecikme', (sira * 90) + 'ms');
			el.classList.add('nc-belir');
			gozcu.observe(el);
		});
	}

	// Kitap sayfası: kapak görselinden uyumlu tonlar
	var urunSayfa = document.querySelector('.kitap-detay.nc-urun');
	var kapakImg = urunSayfa && urunSayfa.querySelector('.nc-urun__kapak img');
	if (urunSayfa && kapakImg) {
		var kapakKaynak = kapakImg.getAttribute('src');

		var sinirla = function (deger, alt, ust) {
			return Math.max(alt, Math.min(ust, deger));
		};
		var rgbYazi = function (r, g, b) {
			return 'rgb(' + Math.round(r) + ', ' + Math.round(g) + ', ' + Math.round(b) + ')';
		};
		var rgbHsl = function (r, g, b) {
			r /= 255; g /= 255; b /= 255;
			var max = Math.max(r, g, b), min = Math.min(r, g, b);
			var h = 0, s = 0, l = (max + min) / 2;
			var d = max - min;
			if (d) {
				s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
				if (max === r) h = (g - b) / d + (g < b ? 6 : 0);
				else if (max === g) h = (b - r) / d + 2;
				else h = (r - g) / d + 4;
				h *= 60;
			}
			return { h: h, s: s, l: l };
		};
		var hslRgb = function (h, s, l) {
			h = ((h % 360) + 360) % 360;
			var c = (1 - Math.abs(2 * l - 1)) * s;
			var x = c * (1 - Math.abs((h / 60) % 2 - 1));
			var m = l - c / 2;
			var r = 0, g = 0, b = 0;
			if (h < 60) { r = c; g = x; }
			else if (h < 120) { r = x; g = c; }
			else if (h < 180) { g = c; b = x; }
			else if (h < 240) { g = x; b = c; }
			else if (h < 300) { r = x; b = c; }
			else { r = c; b = x; }
			return { r: (r + m) * 255, g: (g + m) * 255, b: (b + m) * 255 };
		};
		var isik = function (r, g, b) {
			var kanal = function (v) {
				v /= 255;
				return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
			};
			return 0.2126 * kanal(r) + 0.7152 * kanal(g) + 0.0722 * kanal(b);
		};
		var koyulastir = function (h, s, l) {
			var rgb = hslRgb(h, s, l);
			var guvenlik = 0;
			while (isik(rgb.r, rgb.g, rgb.b) > 0.28 && l > 0.18 && guvenlik < 16) {
				l -= 0.03;
				rgb = hslRgb(h, s, l);
				guvenlik++;
			}
			return { h: h, s: s, l: l, rgb: rgb };
		};

		var kapakTonuUygula = function (kaynak) {
			var img = new Image();
			img.onload = function () {
				var canvas = document.createElement('canvas');
				var w = 42, h = 58;
				canvas.width = w;
				canvas.height = h;
				var ctx = canvas.getContext('2d');
				if (!ctx) return;
				ctx.drawImage(img, 0, 0, w, h);
				var veri;
				try { veri = ctx.getImageData(0, 0, w, h).data; }
				catch (e) { return; }

				var kovalar = [];
				var i;
				for (i = 0; i < 18; i++) kovalar.push({ agirlik: 0, r: 0, g: 0, b: 0 });
				var notr = { agirlik: 0, r: 0, g: 0, b: 0 };

				for (i = 0; i < veri.length; i += 4) {
					if (veri[i + 3] < 180) continue;
					var hsl = rgbHsl(veri[i], veri[i + 1], veri[i + 2]);
					if (hsl.l < 0.1 || hsl.l > 0.93) continue;
					var agirlik = (0.35 + hsl.s) * (1 - Math.abs(hsl.l - 0.48));
					if (hsl.s < 0.16) {
						notr.agirlik += agirlik * 0.35;
						notr.r += veri[i] * agirlik;
						notr.g += veri[i + 1] * agirlik;
						notr.b += veri[i + 2] * agirlik;
						continue;
					}
					var kova = Math.min(17, Math.floor(hsl.h / 20));
					kovalar[kova].agirlik += agirlik;
					kovalar[kova].r += veri[i] * agirlik;
					kovalar[kova].g += veri[i + 1] * agirlik;
					kovalar[kova].b += veri[i + 2] * agirlik;
				}

				var secilen = null;
				for (i = 0; i < kovalar.length; i++) {
					if (!secilen || kovalar[i].agirlik > secilen.agirlik) secilen = kovalar[i];
				}
				if (!secilen || secilen.agirlik < 1.2) secilen = notr.agirlik > 0 ? notr : null;
				if (!secilen || !secilen.agirlik) return;

				var ortalama = rgbHsl(secilen.r / secilen.agirlik, secilen.g / secilen.agirlik, secilen.b / secilen.agirlik);
				var doygun = ortalama.s < 0.12 ? 0.18 : sinirla(ortalama.s * 1.05, 0.38, 0.72);
				var ana = koyulastir(ortalama.h, doygun, 0.4);
				var koyu = koyulastir(ortalama.h, sinirla(doygun + 0.04, 0.4, 0.74), 0.28);
				var yumusak = hslRgb(ortalama.h, sinirla(doygun * 0.42, 0.16, 0.34), 0.94);
				var cizgi = hslRgb(ortalama.h, sinirla(doygun * 0.38, 0.14, 0.3), 0.84);
				var zemin = hslRgb(ortalama.h, sinirla(doygun * 0.28, 0.1, 0.22), 0.965);

				urunSayfa.style.setProperty('--kapak-ana', rgbYazi(ana.rgb.r, ana.rgb.g, ana.rgb.b));
				urunSayfa.style.setProperty('--kapak-koyu', rgbYazi(koyu.rgb.r, koyu.rgb.g, koyu.rgb.b));
				urunSayfa.style.setProperty('--kapak-yumusak', rgbYazi(yumusak.r, yumusak.g, yumusak.b));
				urunSayfa.style.setProperty('--kapak-cizgi', rgbYazi(cizgi.r, cizgi.g, cizgi.b));
				urunSayfa.style.setProperty('--kapak-zemin', rgbYazi(zemin.r, zemin.g, zemin.b));
				urunSayfa.classList.add('nc-kapak-renk');
			};
			img.src = kaynak;
		};

		if (kapakKaynak) kapakTonuUygula(kapakKaynak);
	}
})();
