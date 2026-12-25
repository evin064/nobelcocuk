<?php
//Ana Sayfa: krem ve renkli bölümler sırayla gelir, her renkli bölümde tek çizim vardır
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
$ncSadeAlt = true; // alt tepelerde koşan çocuk çıkmasın, bu sayfada zaten var (include/alt.php)

function ncE($deger){
	return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8');
}

function ncDuzMetin($html, $uzunluk){
	$metin = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$html), ENT_QUOTES, 'UTF-8')));
	return kisalt($metin, $uzunluk);
}

function ncYasRozeti($kategoriAdi){
	if (preg_match('/(\d+)\s*[-–]\s*(\d+)/u', (string)$kategoriAdi, $m))
		return $m[1].'-'.$m[2];
	if (preg_match('/(\d+)\s*\+/u', (string)$kategoriAdi, $m))
		return $m[1].'+';
	return '';
}

function ncKitapSorgusu($kosul, $limit){
	return "select ".urunListeAlanlari().",urunler.aciklama,urunler.rights_aciklama,kategoriler.kategori as kategoriAdi
		from urunler
		left join olculer on olculer.id=urunler.olculer
		left join kategoriler on kategoriler.id=urunler.kategori
		where urunler.durum='1' and ".$kosul."
		order by urunler.id DESC LIMIT ".(int)$limit;
}

function ncKitapKarti($Rs, $sira){
	global $url;
	$link = $url.$Rs['seoUrl'].'_'.$Rs['id'].'.html';
	$baslik = urunBaslik($Rs);
	$yas = ncYasRozeti($Rs['kategoriAdi']);
	$resim = urunResim($Rs['seoUrl'], $Rs['id'], true);
	?>
	<div class="nc-kitap">
		<?php echo kitapYoutubeIkon($Rs['video']); ?>
		<a class="nc-kitap__kapak" href="<?php echo ncE($link); ?>" style="--kapak:url('<?php echo ncE($resim); ?>')">
			<img src="<?php echo ncE($resim); ?>" alt="<?php echo ncE($baslik); ?>" loading="lazy">
		</a>
		<div class="nc-kitap__govde">
			<span class="nc-kitap__yas"><?php echo $yas !== '' ? ncE($Rs['kategoriAdi']) : '&nbsp;'; ?></span>
			<a class="nc-kitap__baslik" href="<?php echo ncE($link); ?>"><?php echo ncE($baslik); ?></a>
		</div>
	</div>
	<?php
}

function ncKategoriSimgesi($ad, $sira){
	// Kitaplardaki karakterler: templates/images/tema/cizim/
	if (preg_match('/(\d+)\s*(\+|-)/u', $ad, $m)) {
		$yas = (int)$m[1];
		if ($yas >= 8) return 'kedi.png';
		if ($yas >= 5) return 'dans.png';
		if ($yas == 4) return 'at.png';
		if ($yas == 3) return 'kopuk.png';
		return 'zurafa.png';
	}
	if (preg_match('/gen(ç|c)/iu', $ad)) return 'yuruyen.png';
	$yedek = array('inek.png', 'tek-boynuz.png', 'demlik.png', 'top.png', 'araba.png', 'ruzgar.png');
	return $yedek[$sira % count($yedek)];
}


function ncKategoriAlt($ad){
	if (preg_match('/(\d+)\s*(\+|-)/u', $ad, $m)) {
		$yas = (int)$m[1];
		return _t($yas >= 8 ? 'cat_8' : ($yas >= 5 ? 'cat_5' : ($yas == 4 ? 'cat_4' : ($yas == 3 ? 'cat_3' : 'cat_0'))));
	}
	return preg_match('/gen(ç|c)/iu', $ad) ? _t('cat_genc') : '';
}
?>

<section class="nc-tanitim">
	<div class="nc-kap nc-tanitim__ic">
		<div class="nc-tanitim__metin">
			<h1><?php echo _t('hero_title'); ?></h1>
			<p><?php echo _t('hero_text'); ?></p>
			<div class="nc-dugmeler">
				<a class="nc-dugme nc-dugme--acik" href="<?=$url;?>kitaplar/"><?php echo _t('hero_books'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				<?php echo nobelKitapDugme('', false); ?>
			</div>
			<ul class="nc-tanitim__bilgiler">
				<li><i class="fas fa-child" aria-hidden="true"></i> <?php echo _t('hero_fact_age'); ?></li>
				<li><i class="fas fa-headphones" aria-hidden="true"></i> <?php echo _t('hero_fact_audio'); ?></li>
				<li><i class="fas fa-globe" aria-hidden="true"></i> <?php echo _t('hero_fact_world'); ?></li>
			</ul>
		</div>
		<img class="nc-tanitim__cizim" src="<?=$url;?>templates/images/tema/cizim/cadir.jpg" alt="" width="722" height="413">
	</div>
</section>

<?php
// KAMPANYALAR (yönetim panelindeki slider görselleri)
_dbSorgu($DbGorsel, "select * from sayfa_gorseller_icerik where gorsel='1' and durum='1' order by id DESC");
if (mysqli_num_rows($DbGorsel) > 0) {
?>
<section class="nc-hero">
	<div class="nc-hero__ic" uk-slider="autoplay: true; autoplay-interval: 6000; finite: false">
		<div class="uk-slider-container">
			<ul class="uk-slider-items uk-child-width-1-1">
				<?php while ($RsGorsel = mysqli_fetch_assoc($DbGorsel)) {
					$gorselSrc = $url.'images/sliders/mega/'.$RsGorsel['seoUrl'].'.jpg';
				?>
				<li>
					<?php if (!empty($RsGorsel['url'])) { ?>
					<a href="<?php echo ncE($RsGorsel['url']); ?>"><img src="<?php echo ncE($gorselSrc); ?>" alt="<?php echo ncE($site); ?>"></a>
					<?php } else { ?>
					<img src="<?php echo ncE($gorselSrc); ?>" alt="<?php echo ncE($site); ?>">
					<?php } ?>
				</li>
				<?php } ?>
			</ul>
		</div>
		<a class="nc-ok nc-ok--sol" href="#" uk-slider-item="previous" aria-label="Önceki"><i class="fas fa-chevron-left"></i></a>
		<a class="nc-ok nc-ok--sag" href="#" uk-slider-item="next" aria-label="Sonraki"><i class="fas fa-chevron-right"></i></a>
		<ul class="uk-slider-nav uk-dotnav nc-noktalar"></ul>
	</div>
</section>
<?php } ?>

<div class="nc-sayfa">

<?php
// KATEGORİLER
_dbSorgu($DbKat, "select id,kategori,seoUrl from kategoriler where durum='1' and ustKategori='0' order by id LIMIT 12");
if (mysqli_num_rows($DbKat) == 1) {
	$RsUst = mysqli_fetch_assoc($DbKat);
	_dbSorgu($DbKat, "select id,kategori,seoUrl from kategoriler where durum='1' and ustKategori='".(int)$RsUst['id']."' order by id LIMIT 12");
}
$kategoriListesi = array();
while (($RsKat = mysqli_fetch_assoc($DbKat)) && count($kategoriListesi) < 8)
	$kategoriListesi[] = $RsKat;
usort($kategoriListesi, function ($a, $b) {
	$ya = preg_match('/\d+/', $a['kategori'], $m) ? (int)$m[0] : 99;
	$yb = preg_match('/\d+/', $b['kategori'], $m) ? (int)$m[0] : 99;
	return ($ya == $yb) ? ((int)$a['id'] - (int)$b['id']) : ($ya - $yb);
});
$kategoriAdet = array();
_dbSorgu($DbAdet, "select kategori,count(*) adet from urunler where durum='1' group by kategori");
while ($RsAdet = mysqli_fetch_assoc($DbAdet)) $kategoriAdet[(int)$RsAdet['kategori']] = (int)$RsAdet['adet'];
if (count($kategoriListesi) > 0) {
?>
<section class="nc-bolum nc-kategoriler nc-yol">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('home_categories'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
			<p><?php echo _t('home_categories_sub'); ?></p>
		</div>
		<ul class="nc-kategori-liste">
			<?php foreach ($kategoriListesi as $k => $RsKat) { ?>
			<li>
				<a href="<?php echo ncE($url.$RsKat['seoUrl'].'/'); ?>" class="nc-kategori nc-kategori--<?php echo $k % 8; ?>" style="--k:<?php echo $k; ?>">
					<span class="nc-kategori__simge" aria-hidden="true"><img src="<?=$url;?>templates/images/tema/cizim/<?php echo ncKategoriSimgesi($RsKat['kategori'], $k); ?>" alt="" loading="lazy"></span>
					<span class="nc-kategori__yazi">
						<span class="nc-kategori__ad"><?php echo ncE($RsKat['kategori']); ?></span>
						<?php if (($katAlt = ncKategoriAlt($RsKat['kategori'])) !== '') { ?><span class="nc-kategori__alt"><?php echo $katAlt; ?></span><?php } ?>
						<?php if (!empty($kategoriAdet[(int)$RsKat['id']])) { ?><span class="nc-kategori__adet"><?php echo sprintf(_t($kategoriAdet[(int)$RsKat['id']] == 1 ? 'cat_count_1' : 'cat_count'), $kategoriAdet[(int)$RsKat['id']]); ?></span><?php } ?>
					</span>
				</a>
			</li>
			<?php } ?>
		</ul>
	</div>
</section>
<?php } ?>

<?php
// YENİ ÇIKANLAR
_dbSorgu($Db, ncKitapSorgusu("yeni='1'", 20));
if (mysqli_num_rows($Db) > 0) {
?>
<section class="nc-bolum nc-bant nc-vitrin">
	<div class="nc-kap nc-vitrin__ic">
		<div class="nc-vitrin__giris">
			<span class="nc-etiket"><?php echo _t('home_new_releases'); ?></span>
			<h2 class="nc-renkli"><?php echo _t('home_new_title'); ?></h2>
			<p><?php echo _t('home_new_text'); ?></p>
			<a class="nc-dugme" href="<?=$url;?>kitaplar/"><?php echo _t('home_all_books'); ?> <i class="fas fa-arrow-right"></i></a>
			<img class="nc-vitrin__cizim" src="<?=$url;?>templates/images/tema/cizim/top.png" alt="" width="385" height="270" loading="lazy">
		</div>
		<div class="nc-vitrin__kaydirici" uk-slider="finite: true">
			<div class="uk-slider-container">
				<ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@s uk-grid uk-grid-small">
					<?php $s = 0; while ($Rs = mysqli_fetch_assoc($Db)) { ?>
					<li><?php ncKitapKarti($Rs, $s++); ?></li>
					<?php } ?>
				</ul>
			</div>
			<a class="nc-ok nc-ok--sol" href="#" uk-slider-item="previous" aria-label="Önceki"><i class="fas fa-chevron-left"></i></a>
			<a class="nc-ok nc-ok--sag" href="#" uk-slider-item="next" aria-label="Sonraki"><i class="fas fa-chevron-right"></i></a>
			<ul class="uk-slider-nav uk-dotnav nc-noktalar"></ul>
		</div>
	</div>
</section>
<?php } ?>

<?php
// EDİTÖRÜN ÖNERİSİ: bir kitap büyük, dördü yanında liste (Yeni Çıkanlar'dan bilerek farklı)
_dbSorgu($Db, ncKitapSorgusu("oneCikar='1'", 5));
$oneriler = array();
while ($Rs = mysqli_fetch_assoc($Db)) $oneriler[] = $Rs;
if (count($oneriler) > 0) {
	$ilk = array_shift($oneriler);
	$ilkLink = $url.$ilk['seoUrl'].'_'.$ilk['id'].'.html';
?>
<section class="nc-bolum nc-oneri">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<span class="nc-etiket"><?php echo _t('home_editors_tag'); ?></span>
			<h2><span class="nc-renkli"><?php echo _t('home_editors_title'); ?></span></h2>
		</div>
		<div class="nc-oneri__ic<?php if (count($oneriler) == 0) echo ' nc-oneri__ic--tek'; ?>">
			<article class="nc-oneri__buyuk">
				<a class="nc-oneri__kapak" href="<?php echo ncE($ilkLink); ?>"><img src="<?php echo ncE(urunResim($ilk['seoUrl'], $ilk['id'], true)); ?>" alt="<?php echo ncE(urunBaslik($ilk)); ?>" loading="lazy"></a>
				<div>
					<?php if ((string)$ilk['kategoriAdi'] !== '') { ?><span class="nc-oneri__yas"><?php echo ncE($ilk['kategoriAdi']); ?></span><?php } ?>
					<h3><a href="<?php echo ncE($ilkLink); ?>"><?php echo ncE(urunBaslik($ilk)); ?></a></h3>
					<p><?php echo ncE(ncDuzMetin(urunAciklamaIcerik($ilk), 230)); ?></p>
					<a class="nc-dugme" href="<?php echo ncE($ilkLink); ?>"><?php echo _t('book_view'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				</div>
			</article>
			<?php if (count($oneriler) > 0) { ?>
			<div class="nc-oneri__diger">
				<h3><?php echo _t('home_editors_more'); ?></h3>
				<ul>
					<?php foreach ($oneriler as $Rs) { ?>
					<li><a href="<?php echo ncE($url.$Rs['seoUrl'].'_'.$Rs['id'].'.html'); ?>">
						<img src="<?php echo ncE(urunResim($Rs['seoUrl'], $Rs['id'], true)); ?>" alt="" loading="lazy">
						<span><strong><?php echo ncE(urunBaslik($Rs)); ?></strong><em><?php echo ncE($Rs['kategoriAdi']); ?></em></span>
						<i class="fas fa-chevron-right" aria-hidden="true"></i>
					</a></li>
					<?php } ?>
				</ul>
			</div>
			<?php } ?>
		</div>
	</div>
</section>
<?php } ?>

<?php
// HİKÂYEMİZ: marka tanıtımı, yönetim panelindeki video ve dönüm noktaları
_dbSorgu($DBV, "Select * from video where id='1'");
$RsV = mysqli_fetch_assoc($DBV);
if ($RsV) {
	if ($RsV['gorsel'] == "." || empty($RsV['gorsel']))
		$videoGorsel = 'https://i.ytimg.com/vi/'.str_replace("https://www.youtube.com/watch?v=", "", $RsV['adres']).'/hqdefault.jpg';
	else
		$videoGorsel = $url.'images/video/'.$RsV['gorsel'];
}
?>
<section class="nc-bolum nc-bant nc-hikaye">
	<div class="nc-kap">
		<div class="nc-hikaye__ic<?php if (!$RsV) echo ' nc-hikaye__ic--videosuz'; ?>">
			<div class="nc-hikaye__metin">
				<span class="nc-etiket"><?php echo _t('home_story_tag'); ?></span>
				<h2 class="nc-renkli"><?php echo _t('story_title'); ?></h2>
				<p><?php echo _t('story_text'); ?></p>
				<a class="nc-dugme" href="<?=$url;?>hakkimizda/"><?php echo _t('story_more'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
			<img class="nc-hikaye__cizim" src="<?=$url;?>templates/images/tema/cizim/lizzy.jpg" alt="" aria-hidden="true" loading="lazy">
			<?php if ($RsV) { ?>
			<a class="nc-hikaye__video" href="<?php echo ncE($RsV['adres']); ?>" target="_blank" rel="noopener noreferrer">
				<span class="nc-hikaye__gorsel" style="background-image:url('<?php echo ncE($videoGorsel); ?>');"><span class="nc-video__oynat" aria-hidden="true"><i class="fas fa-play"></i></span></span>
				<span class="nc-hikaye__ad"><strong><?php echo ncE($RsV['baslik']); ?></strong><em><?php echo _t('home_watch_video'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></em></span>
			</a>
			<?php } ?>
		</div>
		<ol class="nc-hikaye__yillar">
			<li><strong>1984</strong><span><?php echo _t('story_1984'); ?></span></li>
			<li><strong>2011</strong><span><?php echo _t('story_2011'); ?></span></li>
			<li><strong>2017</strong><span><?php echo _t('story_2017'); ?></span></li>
			<li><strong><?php echo _t('story_now_label'); ?></strong><span><?php echo _t('story_now'); ?></span></li>
		</ol>
	</div>
</section>

<?php
// BLOG
_dbSorgu2($DB, "select * from blog_yazilar where durum='1' order by id desc LIMIT 4");
if (mysqli_num_rows($DB) > 0) {
?>
<section class="nc-bolum nc-blog">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('home_blog_title'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
			<p><?php echo _t('home_blog_sub'); ?></p>
		</div>
		<div class="nc-blog__ic">
			<ul class="nc-blog-liste">
				<?php while ($Rs = mysqli_fetch_assoc($DB)) {
					_dbSorgu2($DBGorsel, "select * from blog_resim where blogId='".$Rs['id']."'");
					$RsGorsel = mysqli_fetch_assoc($DBGorsel);
					$blogLink = $url.'blog/'.$Rs['seoUrl'].'.html';
				?>
				<li>
					<a class="nc-blog-kart" href="<?php echo ncE($blogLink); ?>">
						<span class="nc-blog-kart__gorsel" style="background-image:url('<?php echo ncE($url.'images/blog/standart/'.$RsGorsel['kod'].'.jpg'); ?>');"></span>
						<span class="nc-blog-kart__govde">
							<strong><?php echo ncE(kisalt($Rs['baslik'], 70)); ?></strong>
							<time><?php echo ncE(tarihTR(substr($Rs['olusturmaTarihi'], 0, 10))); ?></time>
							<span class="nc-blog-kart__devam"><?php echo _t('blog_read_more'); ?> <i class="fas fa-arrow-right"></i></span>
						</span>
					</a>
				</li>
				<?php } ?>
			</ul>
		</div>
	</div>
</section>
<?php } ?>

<?php
// YAKINDA
_dbSorgu($Db, ncKitapSorgusu("yakinda='1'", 20));
if (mysqli_num_rows($Db) > 0) {
?>
<section class="nc-bolum nc-bant nc-vitrin nc-vitrin--ters<?php if (mysqli_num_rows($Db) < 3) echo ' nc-vitrin--az'; ?>">
	<div class="nc-kap nc-vitrin__ic">
		<div class="nc-vitrin__giris">
			<span class="nc-etiket"><?php echo _t('home_coming_soon'); ?></span>
			<h2 class="nc-renkli"><?php echo _t('home_coming_title'); ?></h2>
			<p><?php echo _t('home_coming_text'); ?></p>
			<img class="nc-vitrin__cizim nc-vitrin__cizim--genis" src="<?=$url;?>templates/images/tema/cizim/ruzgar.png" alt="" width="737" height="509" loading="lazy">
		</div>
		<div class="nc-vitrin__kaydirici" uk-slider="finite: true">
			<div class="uk-slider-container">
				<ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@s uk-grid uk-grid-small">
					<?php $s = 2; while ($Rs = mysqli_fetch_assoc($Db)) { ?>
					<li><?php ncKitapKarti($Rs, $s++); ?></li>
					<?php } ?>
				</ul>
			</div>
			<a class="nc-ok nc-ok--sol" href="#" uk-slider-item="previous" aria-label="Önceki"><i class="fas fa-chevron-left"></i></a>
			<a class="nc-ok nc-ok--sag" href="#" uk-slider-item="next" aria-label="Sonraki"><i class="fas fa-chevron-right"></i></a>
			<ul class="uk-slider-nav uk-dotnav nc-noktalar"></ul>
		</div>
	</div>
</section>
<?php } ?>

<?php
// İŞ ORTAKLARI
_dbSorgu($DBIS, "SELECT * from is_ortaklari order by baslik");
if (mysqli_num_rows($DBIS) > 0) {
?>
<section class="nc-bolum nc-ortaklar">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<h2><span class="nc-renkli"><?php echo _t('partners_title'); ?></span></h2>
			<p><?php echo _t('partners_text'); ?></p>
		</div>
		<ul class="nc-ortak-liste">
			<?php while ($RsIS = mysqli_fetch_assoc($DBIS)) { ?>
			<li class="nc-ortak"><img src="<?php echo ncE($url.'images/isOrtaklari/'.$RsIS['logo']); ?>" alt="<?php echo ncE($RsIS['baslik']); ?>" title="<?php echo ncE($RsIS['baslik']); ?>" loading="lazy"></li>
			<?php } ?>
		</ul>
		<p class="nc-ortaklar__hak"><a class="nc-dugme" href="<?=$url;?>rights/"><?php echo _t('partners_rights'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a></p>
	</div>
</section>
<?php } ?>
</div>
