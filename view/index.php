<?php
//Ana Sayfa
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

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
	$renkler = array('yesil', 'turuncu', 'mor', 'pembe', 'mavi');
	$resim = urunResim($Rs['seoUrl'], $Rs['id'], true);
	?>
	<div class="nc-kitap">
		<?php echo kitapYoutubeIkon($Rs['video']); ?>
		<a class="nc-kitap__kapak" href="<?php echo ncE($link); ?>">
			<img src="<?php echo ncE($resim); ?>" alt="<?php echo ncE($baslik); ?>" loading="lazy">
			<?php if ($yas !== '') { ?><span class="nc-rozet nc-rozet--<?php echo $renkler[$sira % count($renkler)]; ?>"><?php echo ncE($yas); ?></span><?php } ?>
		</a>
		<div class="nc-kitap__govde">
			<a class="nc-kitap__baslik" href="<?php echo ncE($link); ?>"><?php echo ncE($baslik); ?></a>
		</div>
	</div>
	<?php
}

function ncKategoriSimgesi($ad, $sira){
	if (preg_match('/(\d+)\s*\+/u', $ad, $m)) {
		$yas = (int)$m[1];
		if ($yas >= 8) return 'kat-tavsan.png';
		if ($yas >= 5) return 'kat-panda.png';
		if ($yas == 4) return 'kat-tilki.png';
		return 'kat-fil.png';
	}
	$eslesmeler = array(
		'/masal/iu' => 'yildiz',
		'/(bilim|doğa|doga)/iu' => 'agac',
		'/macera/iu' => 'roket',
		'/(duygu|değer|deger)/iu' => 'kalp',
		'/(eğitic|egitic|etkinlik|okul)/iu' => 'canta',
		'/(hikaye|öykü|oyku)/iu' => 'aslan',
	);
	foreach ($eslesmeler as $desen => $simge) {
		if (preg_match($desen, $ad))
			return $simge.'.jpg';
	}
	$yedek = array('aslan', 'agac', 'yildiz', 'roket', 'kalp', 'canta');
	return $yedek[$sira % count($yedek)].'.jpg';
}

$ucakSvg = '<svg viewBox="0 0 120 60" aria-hidden="true"><path d="M2 50c20-4 40-22 70-18" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5" fill="none"/><path d="M78 30l38-18-14 34-9-11-15-5z" fill="#fff" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M93 35l23-23" stroke="currentColor" stroke-width="2"/></svg>';

$bulutSvg = '<svg viewBox="0 0 200 100"><g fill="#fff"><circle cx="62" cy="60" r="30"/><circle cx="102" cy="44" r="38"/><circle cx="146" cy="62" r="27"/><rect x="34" y="58" width="140" height="32" rx="16"/></g></svg>';
$yildizSvg = '<svg viewBox="0 0 24 24"><path d="M12 0c1 6.5 5 10.5 12 12-7 1.5-11 5.5-12 12-1-6.5-5-10.5-12-12 7-1.5 11-5.5 12-12z" fill="currentColor"/></svg>';
$balonResim = '<img src="'.ncE($url.'templates/images/tema/balon.png').'" alt="" loading="lazy">';
$kelebekResim = '<img src="'.ncE($url.'templates/images/tema/kelebek.png').'" alt="" loading="lazy">';
$kagitUcakSvg = '<svg viewBox="0 0 64 40"><path d="M2 21L62 3 42 37 31 25z" fill="#fff" stroke="#6b3fa0" stroke-width="2" stroke-linejoin="round"/><path d="M31 25L62 3" stroke="#6b3fa0" stroke-width="2"/><path d="M31 25l3 10 8 2" fill="#e8dcf6" stroke="#6b3fa0" stroke-width="2" stroke-linejoin="round"/></svg>';
?>

<?php
// HERO (yönetim panelindeki slider görselleri)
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
	<svg class="nc-dalga nc-dalga--alt" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30c180 30 360 30 540 10s360-30 540-10 270 25 360 20v10H0z" fill="currentColor"/></svg>
	<span class="nc-hero__bulut nc-hero__bulut--sol" aria-hidden="true"><?php echo $bulutSvg; ?></span>
	<span class="nc-hero__bulut nc-hero__bulut--sag" aria-hidden="true"><?php echo $bulutSvg; ?></span>
</section>
<?php } ?>

<div class="nc-sayfa">
<div class="nc-arkaplan" aria-hidden="true">
	<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-ust" src="<?=$url;?>templates/images/tema/cocuk-kedi.jpg" alt="">
	<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-ust" src="<?=$url;?>templates/images/tema/kiz-fil.jpg" alt="">
	<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-alt" src="<?=$url;?>templates/images/tema/sato.jpg" alt="" loading="lazy">
	<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-alt" src="<?=$url;?>templates/images/tema/zurafa.jpg" alt="" loading="lazy">
</div>
<div class="nc-sihir" aria-hidden="true">
	<?php for ($b = 1; $b <= 6; $b++) { ?><span class="nc-sihir__bulut nc-sihir__bulut--<?php echo $b; ?>"><?php echo $bulutSvg; ?></span><?php } ?>
	<?php for ($y = 1; $y <= 16; $y++) { ?><span class="nc-sihir__yildiz nc-sihir__yildiz--<?php echo $y; ?>"><?php echo $yildizSvg; ?></span><?php } ?>
	<?php for ($b = 1; $b <= 3; $b++) { ?><span class="nc-sihir__balon nc-sihir__balon--<?php echo $b; ?>"><?php echo $balonResim; ?></span><?php } ?>
	<?php for ($k = 1; $k <= 2; $k++) { ?><span class="nc-sihir__kelebek nc-sihir__kelebek--<?php echo $k; ?>"><span><?php echo $kelebekResim; ?></span></span><?php } ?>
	<span class="nc-sihir__ucus"><span class="nc-sihir__ucak"><?php echo $kagitUcakSvg; ?></span></span>
</div>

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
if (count($kategoriListesi) > 0) {
?>
<section class="nc-bolum nc-kategoriler">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('home_categories'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
			<p><?php echo _t('home_categories_sub'); ?></p>
		</div>
		<ul class="nc-kategori-liste">
			<?php foreach ($kategoriListesi as $k => $RsKat) { ?>
			<li>
				<a href="<?php echo ncE($url.$RsKat['seoUrl'].'/'); ?>" class="nc-kategori nc-kategori--<?php echo $k % 8; ?>" style="--k:<?php echo $k; ?>">
					<span class="nc-kategori__simge" aria-hidden="true"><img src="<?=$url;?>templates/images/tema/kategori/<?php echo ncKategoriSimgesi($RsKat['kategori'], $k); ?>" alt="" width="120" height="120" loading="lazy"></span>
					<span class="nc-kategori__ad"><?php echo ncE($RsKat['kategori']); ?></span>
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
<section class="nc-bolum nc-vitrin">
	<div class="nc-kap nc-vitrin__ic">
		<div class="nc-vitrin__giris">
			<span class="nc-etiket"><?php echo _t('home_new_releases'); ?></span>
			<span class="nc-ucak nc-ucak--kucuk" aria-hidden="true"><?php echo $ucakSvg; ?></span>
			<h2 class="nc-renkli"><?php echo _t('home_new_title'); ?></h2>
			<p><?php echo _t('home_new_text'); ?></p>
			<a class="nc-dugme nc-dugme--cerceve" href="<?=$url;?>kitaplar/"><?php echo _t('home_all_books'); ?> <i class="fas fa-arrow-right"></i></a>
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
// EDİTÖRÜN ÖNERİSİ
_dbSorgu($Db, ncKitapSorgusu("oneCikar='1'", 10));
if (mysqli_num_rows($Db) > 0) {
?>
<section class="nc-bolum nc-oneri">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--yan">
			<div>
				<span class="nc-el-yazisi"><?php echo _t('home_editors_tag'); ?></span>
				<h2 class="nc-renkli"><?php echo _t('home_editors_title'); ?></h2>
			</div>
			<a class="nc-dugme nc-dugme--kucuk nc-dugme--cerceve" href="<?=$url;?>kitaplar/"><?php echo _t('home_all_books'); ?> <i class="fas fa-arrow-right"></i></a>
		</div>
		<div uk-slider="finite: true">
			<div class="uk-slider-container">
				<ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-1-5@m uk-grid uk-grid-small">
					<?php $s = 0; while ($Rs = mysqli_fetch_assoc($Db)) { ?>
					<li><?php ncKitapKarti($Rs, $s++); ?></li>
					<?php } ?>
				</ul>
			</div>
			<ul class="uk-slider-nav uk-dotnav nc-noktalar"></ul>
		</div>
	</div>
</section>
<?php } ?>

<?php
// YAKINDA
_dbSorgu($Db, ncKitapSorgusu("yakinda='1'", 20));
if (mysqli_num_rows($Db) > 0) {
?>
<section class="nc-bolum nc-vitrin nc-vitrin--ters">
	<div class="nc-kap nc-vitrin__ic">
		<div class="nc-vitrin__giris">
			<span class="nc-etiket nc-etiket--turuncu"><?php echo _t('home_coming_soon'); ?></span>
			<h2 class="nc-renkli"><?php echo _t('home_coming_title'); ?></h2>
			<p><?php echo _t('home_coming_text'); ?></p>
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
// VİDEO
_dbSorgu($DBV, "Select * from video where id='1'");
$RsV = mysqli_fetch_assoc($DBV);
if ($RsV) {
	if ($RsV['gorsel'] == "." || empty($RsV['gorsel'])) {
		$Ylink = str_replace("https://www.youtube.com/watch?v=", "", $RsV['adres']);
		$youtubeGorsel = 'https://i.ytimg.com/vi/'.$Ylink.'/hqdefault.jpg';
	} else {
		$youtubeGorsel = $url.'images/video/'.$RsV['gorsel'];
	}
?>
<section class="nc-bolum nc-video">
	<div class="nc-kap nc-video__ic">
		<a class="nc-video__gorsel" href="<?php echo ncE($RsV['adres']); ?>" target="_blank" rel="noopener noreferrer" style="background-image:url('<?php echo ncE($youtubeGorsel); ?>');">
			<span class="nc-video__oynat" aria-hidden="true"><i class="fas fa-play"></i></span>
		</a>
		<div class="nc-video__metin">
			<span class="nc-etiket nc-etiket--mor"><?php echo _t('home_story_tag'); ?></span>
			<h2 class="nc-renkli"><?php echo ncE($RsV['baslik']); ?></h2>
			<p><?php echo ncE(ncDuzMetin($RsV['aciklama'], 220)); ?></p>
			<a class="nc-dugme" href="<?php echo ncE($RsV['adres']); ?>" target="_blank" rel="noopener noreferrer"><?php echo _t('home_watch_video'); ?> <i class="fas fa-arrow-right"></i></a>
		</div>
		<div class="nc-not nc-not--video" aria-hidden="true">
			<span class="nc-ucak nc-ucak--kucuk"><?php echo $ucakSvg; ?></span>
			<?php echo _t('home_note_dream'); ?>
		</div>
	</div>
</section>
<?php } ?>

<section class="nc-bolum nc-yarismalar">
	<div class="nc-kap">
		<div class="nc-baslik nc-baslik--orta">
			<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('menu_contests'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
			<p><?php echo _t('home_contests_sub'); ?></p>
		</div>
		<ul class="nc-yarisma-liste">
			<li>
				<a class="nc-yarisma nc-yarisma--oyku" href="<?=$url;?>hikaye-yarismasi/">
					<span class="nc-yarisma__gorsel"><img src="<?=$url;?>templates/images/tema/yarisma-oyku.jpg" alt="" width="480" height="360" loading="lazy"></span>
					<span class="nc-yarisma__govde">
						<span class="nc-yarisma__etiket"><?php echo _t('home_story_contest_title'); ?></span>
						<span class="nc-yarisma__metin"><?php echo _t('home_story_contest_text'); ?></span>
						<span class="nc-yarisma__devam"><?php echo _t('home_contest_details'); ?> <i class="fas fa-arrow-right"></i></span>
					</span>
				</a>
			</li>
			<li>
				<a class="nc-yarisma nc-yarisma--resim" href="<?=$url;?>illustrasyon-yarismasi/">
					<span class="nc-yarisma__gorsel"><img src="<?=$url;?>templates/images/tema/yarisma-resim.jpg" alt="" width="480" height="360" loading="lazy"></span>
					<span class="nc-yarisma__govde">
						<span class="nc-yarisma__etiket"><?php echo _t('home_art_contest_title'); ?></span>
						<span class="nc-yarisma__metin"><?php echo _t('home_art_contest_text'); ?></span>
						<span class="nc-yarisma__devam"><?php echo _t('home_contest_details'); ?> <i class="fas fa-arrow-right"></i></span>
					</span>
				</a>
			</li>
		</ul>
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
			<div class="nc-not nc-not--bulut" aria-hidden="true"><?php echo _t('home_note_world'); ?> <i class="far fa-heart"></i></div>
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
			<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('home_partners'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
		</div>
		<div uk-slider="autoplay: true; autoplay-interval: 2500; finite: false">
			<div class="uk-slider-container">
				<ul class="uk-slider-items uk-child-width-1-3 uk-child-width-1-6@m nc-ortak-liste">
					<?php while ($RsIS = mysqli_fetch_assoc($DBIS)) { ?>
					<li><span class="nc-ortak"><img src="<?php echo ncE($url.'images/isOrtaklari/'.$RsIS['logo']); ?>" alt="<?php echo ncE($RsIS['baslik']); ?>" title="<?php echo ncE($RsIS['baslik']); ?>" loading="lazy"></span></li>
					<?php } ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php } ?>
</div>
