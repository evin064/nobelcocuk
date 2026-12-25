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
	var hedefler = document.querySelectorAll('.nc-anasayfa .nc-baslik, .nc-anasayfa .nc-kategori, .nc-vitrin__giris, .nc-kitap, .nc-oneri__buyuk, .nc-oneri__diger, .nc-hikaye__metin, .nc-hikaye__video, .nc-blog-kart');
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
})();
