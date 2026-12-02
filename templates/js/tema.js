/* Nobel Çocuk - masal dünyası etkileşimleri */
(function () {
	var azHareket = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var harfRenkleri = ['#6b3fa0', '#e05589', '#e8862a', '#4f9a3a', '#2f8fc9'];
	var kivilcimRenkleri = ['#ffd45e', '#f07ca2', '#5db3e4', '#7cbf5a', '#b48ad8', '#f5a03a'];
	var kivilcimSembolleri = ['\u2726', '\u2727', '\u2605', '\u2022'];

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

	// Başlık harflerini renklendir
	Array.prototype.forEach.call(document.querySelectorAll('.nc-renkli'), function (el, n) {
		var metin = el.textContent.replace(/\s+/g, ' ').trim();
		if (!metin) return;
		el.textContent = '';
		var gizli = document.createElement('span');
		gizli.className = 'nc-gizli';
		gizli.textContent = metin;
		el.appendChild(gizli);
		var i = 0;
		metin.split(' ').forEach(function (parca, p) {
			if (p > 0) el.appendChild(document.createTextNode(' '));
			var kelime = document.createElement('span');
			kelime.className = 'nc-kelime';
			kelime.setAttribute('aria-hidden', 'true');
			Array.from(parca).forEach(function (harf) {
				var s = document.createElement('span');
				s.className = 'nc-harf';
				s.textContent = harf;
				s.style.color = harfRenkleri[(i + n) % harfRenkleri.length];
				s.style.setProperty('--i', i);
				i++;
				kelime.appendChild(s);
			});
			el.appendChild(kelime);
		});
	});

	function dalgalandir(kapsayici) {
		Array.prototype.forEach.call(kapsayici.querySelectorAll('.nc-renkli'), function (r) {
			r.classList.add('is-dalgalan');
		});
		if (kapsayici.classList && kapsayici.classList.contains('nc-renkli')) kapsayici.classList.add('is-dalgalan');
	}

	// Kaydırdıkça beliren içerik
	var hedefler = document.querySelectorAll('.nc-anasayfa .nc-baslik, .nc-anasayfa .nc-kategori, .nc-vitrin__giris, .nc-kitap, .nc-video__gorsel, .nc-video__metin, .nc-blog-kart, .nc-yarisma, .nc-ortak');
	if (!azHareket && 'IntersectionObserver' in window) {
		var gozcu = new IntersectionObserver(function (girdiler) {
			girdiler.forEach(function (g) {
				if (!g.isIntersecting) return;
				g.target.classList.add('is-gorundu');
				dalgalandir(g.target);
				gozcu.unobserve(g.target);
			});
		}, { rootMargin: '0px 0px -40px 0px' });

		Array.prototype.forEach.call(hedefler, function (el) {
			if (el.getBoundingClientRect().top < window.innerHeight) {
				dalgalandir(el);
				return;
			}
			var li = el.closest('li');
			var sira = li && li.parentNode ? Array.prototype.indexOf.call(li.parentNode.children, li) % 6 : 0;
			el.style.setProperty('--nc-gecikme', (sira * 90) + 'ms');
			el.classList.add('nc-belir');
			gozcu.observe(el);
		});
	} else {
		dalgalandir(document);
	}

	if (azHareket) return;

	// Sihirli değnek: fare izinde ve tıklamada yıldızlar
	function kivilcim(x, y, dx, dy, boyut) {
		var k = document.createElement('span');
		k.className = 'nc-kivilcim';
		k.textContent = kivilcimSembolleri[Math.random() * kivilcimSembolleri.length | 0];
		k.style.left = x + 'px';
		k.style.top = y + 'px';
		k.style.color = kivilcimRenkleri[Math.random() * kivilcimRenkleri.length | 0];
		k.style.fontSize = boyut + 'px';
		k.style.setProperty('--dx', dx + 'px');
		k.style.setProperty('--dy', dy + 'px');
		document.body.appendChild(k);
		setTimeout(function () { k.remove(); }, 1000);
	}

	if (window.matchMedia('(pointer: fine)').matches) {
		var son = 0;
		document.addEventListener('mousemove', function (e) {
			var simdi = Date.now();
			if (simdi - son < 50) return;
			son = simdi;
			kivilcim(e.clientX, e.clientY, Math.random() * 30 - 15, 20 + Math.random() * 20, 10 + Math.random() * 8);
		}, { passive: true });
	}

	document.addEventListener('click', function (e) {
		for (var i = 0; i < 10; i++) {
			var aci = (Math.PI * 2 * i) / 10;
			var mesafe = 40 + Math.random() * 30;
			kivilcim(e.clientX, e.clientY, Math.cos(aci) * mesafe, Math.sin(aci) * mesafe, 12 + Math.random() * 10);
		}
	});
})();
