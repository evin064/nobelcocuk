<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

if (!isset($_GET['yazi']) || $_GET['yazi'] === '')
	die();

get('yazi');
$seoUrl = $yazi;

function ncYaziE($deger){
	return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8');
}

_dbSorgu2($DB, "select * from blog_yazilar where durum='1' and seoUrl='".$seoUrl."'");
if (mysqli_num_rows($DB) == 0) {
	echo '<div class="nc-sayfa nc-yazi-sayfa"><div class="nc-kap"><p class="nc-blog-bos">'.ncYaziE(_t('blog_not_found')).'</p></div></div>';
} else {

$RsYazi = mysqli_fetch_assoc($DB);
$yaziId = (int)$RsYazi['id'];
$yaziBaslik = $RsYazi['baslik'];
$yaziLink = $url.'blog/'.$RsYazi['seoUrl'].'.html';

_dbSorgu2($DBGorsel, "select * from blog_resim where blogId='".$yaziId."'");
$RsGorsel = mysqli_fetch_assoc($DBGorsel);
$kapakGorsel = !empty($RsGorsel['kod']) ? $url.'images/blog/standart/'.$RsGorsel['kod'].'.jpg' : '';

$blogHam = isset($RsYazi['blog']) ? trim((string)$RsYazi['blog']) : '';
if ($blogHam === '')
	$blogHam = (string)$RsYazi['aciklama'];
$blogIcerik = str_replace('<a ', '<a target="_blank" rel="noopener" ', $blogHam);

// Yorumlar: "durum" sütunu varsa onay bekleyenler (2) gösterilmez
_dbSorgu2($DBYorumSutun, "SHOW COLUMNS FROM blog_yorumlar LIKE 'durum'");
$yorumDurumVar = mysqli_num_rows($DBYorumSutun) > 0;
_dbSorgu2($DBYorum, "select * from blog_yorumlar where blogId='".$yaziId."'".($yorumDurumVar ? " and (durum is null or durum<>'2')" : "")." order by id desc");
$yorumlar = array();
while ($RsYorum = mysqli_fetch_assoc($DBYorum))
	$yorumlar[] = $RsYorum;

// Kitap önerisi
$oneriKitaplar = array();
$urunListe = isset($RsYazi['urun']) ? trim((string)$RsYazi['urun']) : '';
if ($urunListe !== '') {
	foreach (preg_split('/\s*,\s*/', $urunListe) as $urunId) {
		$urunId = (int)$urunId;
		if ($urunId <= 0) continue;
		_dbSorgu($DBU, "select * from urunler where durum='1' and id='".$urunId."'");
		if ($RsU = mysqli_fetch_assoc($DBU))
			$oneriKitaplar[] = $RsU;
	}
}

// Anahtar kelimeler
$etiketler = array();
$tagHam = isset($RsYazi['tag']) ? trim((string)$RsYazi['tag']) : '';
if ($tagHam !== '') {
	foreach (explode(',', $tagHam) as $etiket) {
		$etiket = trim($etiket);
		if ($etiket !== '') $etiketler[] = $etiket;
	}
}

$paylasLink = rawurlencode($yaziLink);
$paylasBaslik = rawurlencode($yaziBaslik);
$etiketRenkleri = array('mor', 'pembe', 'turuncu', 'yesil', 'mavi');
?>
<div class="nc-sayfa nc-yazi-sayfa">
	<div class="nc-kap">
		<nav class="nc-urun__yol nc-yazi__yol" aria-label="breadcrumb">
			<a href="<?=$url;?>"><i class="fas fa-home" aria-hidden="true"></i> <?php echo _t('menu_home'); ?></a>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<a href="<?=$url;?>blog/"><?php echo _t('menu_blog'); ?></a>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<span><?php echo ncYaziE($yaziBaslik); ?></span>
		</nav>

		<article class="nc-yazi">
			<header class="nc-yazi__kapak<?php if ($kapakGorsel === '') echo ' nc-yazi__kapak--gorselsiz'; ?>"<?php if ($kapakGorsel !== '') echo ' style="background-image:url(\''.ncYaziE($kapakGorsel).'\');"'; ?>>
				<div class="nc-yazi__kapak-govde">
					<time datetime="<?php echo ncYaziE(substr($RsYazi['olusturmaTarihi'], 0, 10)); ?>"><i class="far fa-calendar-alt" aria-hidden="true"></i> <?php echo ncYaziE(tarihTR(substr($RsYazi['olusturmaTarihi'], 0, 10))); ?></time>
					<h1><?php echo ncYaziE($yaziBaslik); ?></h1>
				</div>
			</header>

			<div class="nc-yazi__duzen">
				<div class="nc-yazi__ana">
					<div class="nc-yazi__paylas">
						<span><?php echo _t('blog_share'); ?>:</span>
						<a class="nc-yazi__paylas-fb" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $paylasLink; ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
						<a class="nc-yazi__paylas-x" href="https://twitter.com/intent/tweet?url=<?php echo $paylasLink; ?>&amp;text=<?php echo $paylasBaslik; ?>" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)"><i class="fab fa-twitter"></i></a>
						<a class="nc-yazi__paylas-wa" href="https://wa.me/?text=<?php echo $paylasBaslik.'%20'.$paylasLink; ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
						<a class="nc-yazi__paylas-yorum" href="#yorumlar"><i class="fas fa-comments" aria-hidden="true"></i> <?php echo count($yorumlar); ?></a>
					</div>

					<?php if (trim(strip_tags((string)$RsYazi['aciklama'])) !== '' && trim((string)$RsYazi['blog']) !== '') { ?>
					<p class="nc-yazi__giris"><?php echo ncYaziE(trim(html_entity_decode(strip_tags((string)$RsYazi['aciklama']), ENT_QUOTES, 'UTF-8'))); ?></p>
					<?php } ?>

					<div class="nc-yazi__icerik">
						<?php echo $blogIcerik; ?>
					</div>

					<?php if (count($oneriKitaplar) > 0) { ?>
					<section class="nc-yazi__bolum nc-yazi__kitaplar">
						<h2 class="nc-urun__bolum-baslik" style="--nc-bolum-renk: var(--nc-turuncu);"><i class="fas fa-book-open" aria-hidden="true"></i><?php echo ncYaziE(rtrim(_t('blog_book_pick'), ': ')); ?></h2>
						<div class="nc-yazi__kitap-liste">
							<?php foreach ($oneriKitaplar as $RsU) {
								$kitapLink = $url.$RsU['seoUrl'].'_'.$RsU['id'].'.html';
								$kitapBaslik = ncYaziE(urunBaslik($RsU));
								$kapakResim = ncYaziE(urunResim($RsU['seoUrl'], $RsU['id'], true));
							?>
							<div class="row yazar-kitap">
								<div class="col">
									<div class="yazar-kitap-resim" style="--kapak:url('<?php echo $kapakResim; ?>')">
										<div class="kitap-kapak-sarmal">
											<a href="<?php echo ncYaziE($kitapLink); ?>" class="yazar-kitap-gorsel-link" title="<?php echo $kitapBaslik; ?>"><?php echo urunBook3D($RsU, urunResim($RsU['seoUrl'], $RsU['id'], true), urunBaslik($RsU)); ?></a>
											<?php echo kitapYoutubeIkon($RsU['video']); ?>
										</div>
									</div>
									<div class="yazar-kitap-aciklama">
										<b><a href="<?php echo ncYaziE($kitapLink); ?>"><?php echo $kitapBaslik; ?></a></b>
									</div>
									<a class="nc-dugme nc-dugme--kucuk nc-yazi__incele" href="<?php echo ncYaziE($kitapLink); ?>"><?php echo ncYaziE(_t('blog_inspect_btn')); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
								</div>
							</div>
							<?php } ?>
						</div>
					</section>
					<?php } ?>

					<?php if (count($etiketler) > 0) { ?>
					<section class="nc-yazi__bolum nc-yazi__etiketler" aria-label="<?php echo ncYaziE(_t('blog_keywords')); ?>">
						<div class="nc-yazi__etiket-liste">
							<?php foreach ($etiketler as $sira => $etiket) { ?>
							<a class="nc-yazi__etiket nc-yazi__etiket--<?php echo $etiketRenkleri[$sira % count($etiketRenkleri)]; ?>" href="<?=$url;?>blog/?etiket=<?php echo rawurlencode($etiket); ?>">#<?php echo ncYaziE($etiket); ?></a>
							<?php } ?>
						</div>
					</section>
					<?php } ?>

					<section class="nc-yazi__bolum nc-yazi__yorumlar" id="yorumlar">
						<h2 class="nc-urun__bolum-baslik" style="--nc-bolum-renk: var(--nc-mavi);"><i class="fas fa-comments" aria-hidden="true"></i><?php echo _t('blog_comments_title'); ?> <span class="nc-yazi__sayi"><?php echo count($yorumlar); ?></span></h2>
						<?php if (count($yorumlar) == 0) { ?>
						<p class="nc-yazi__bos"><?php echo ncYaziE(_t('blog_no_comments')); ?></p>
						<?php } else { ?>
						<ul class="nc-yazi__yorum-liste">
							<?php foreach ($yorumlar as $RsYorum) {
								$yorumIsim = trim(html_entity_decode(strip_tags((string)$RsYorum['isim']), ENT_QUOTES, 'UTF-8'));
								$harf = function_exists('mb_substr') ? mb_strtoupper(mb_substr($yorumIsim, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($yorumIsim, 0, 1));
							?>
							<li>
								<span class="nc-yazi__avatar" aria-hidden="true"><?php echo ncYaziE($harf); ?></span>
								<div>
									<strong><?php echo ncYaziE($yorumIsim); ?></strong>
									<p><?php echo nl2br(ncYaziE(html_entity_decode(strip_tags((string)$RsYorum['yorum']), ENT_QUOTES, 'UTF-8'))); ?></p>
								</div>
							</li>
							<?php } ?>
						</ul>
						<?php } ?>

						<button type="button" class="nc-dugme nc-yazi__yorum-ac" id="yorumYazAc"><i class="fas fa-pen" aria-hidden="true"></i> <?php echo _t('blog_write_comment_btn'); ?></button>
						<form class="nc-yazi__form" id="ncYorumForm" hidden novalidate>
							<input type="hidden" name="blogId" value="<?php echo $yaziId; ?>">
							<input type="text" name="web" class="nc-yazi__tuzak" tabindex="-1" autocomplete="off" aria-hidden="true">
							<label><span><?php echo _t('comment_name'); ?></span><input type="text" name="isim" maxlength="60" required autocomplete="name"></label>
							<label><span><?php echo _t('comment_text'); ?></span><textarea name="yorum" rows="5" maxlength="1000" required></textarea></label>
							<div class="nc-yazi__guvenlik">
								<img src="<?=$url;?>guvenlikKodu.jpg?kod=<?php echo time(); ?>" alt="<?php echo ncYaziE(_t('comment_code')); ?>" width="200" height="65" id="yorumGuvenlikResim">
								<button type="button" class="nc-yazi__kod-yenile" id="yorumKodYenile" aria-label="<?php echo ncYaziE(_t('comment_refresh')); ?>"><i class="fas fa-sync-alt"></i></button>
								<label><span><?php echo _t('comment_code'); ?></span><input type="text" name="gkod" maxlength="6" inputmode="numeric" required autocomplete="off"></label>
							</div>
							<button type="submit" class="nc-dugme"><i class="fas fa-paper-plane" aria-hidden="true"></i> <?php echo _t('blog_submit_comment'); ?></button>
							<p class="nc-yazi__form-mesaj" id="yorumMesaj" role="status"></p>
						</form>
					</section>
				</div>

				<aside class="nc-yazi__yan">
					<div class="nc-yazi__yan-kart">
						<h2 class="nc-urun__bolum-baslik" style="--nc-bolum-renk: var(--nc-yesil);"><i class="fas fa-feather-alt" aria-hidden="true"></i><?php echo _t('blog_other_posts'); ?></h2>
						<ul class="nc-yazi__diger">
							<?php
							_dbSorgu2($DBDiger, "select * from blog_yazilar where durum='1' and id<>'".$yaziId."' order by id desc LIMIT 8");
							while ($RsDiger = mysqli_fetch_assoc($DBDiger)) {
								_dbSorgu2($DBDigerGorsel, "select kod from blog_resim where blogId='".(int)$RsDiger['id']."' LIMIT 1");
								$RsDigerGorsel = mysqli_fetch_assoc($DBDigerGorsel);
							?>
							<li>
								<a href="<?php echo ncYaziE($url.'blog/'.$RsDiger['seoUrl'].'.html'); ?>">
									<span class="nc-yazi__diger-gorsel"<?php if (!empty($RsDigerGorsel['kod'])) echo ' style="background-image:url(\''.ncYaziE($url.'images/blog/small/'.$RsDigerGorsel['kod'].'.jpg').'\');"'; ?>></span>
									<span class="nc-yazi__diger-govde">
										<strong><?php echo ncYaziE($RsDiger['baslik']); ?></strong>
										<time><?php echo ncYaziE(tarihTR(substr($RsDiger['olusturmaTarihi'], 0, 10))); ?></time>
									</span>
								</a>
							</li>
							<?php } ?>
						</ul>
						<a class="nc-yazi__tumu" href="<?=$url;?>blog/"><?php echo _t('blog_all_posts'); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				</aside>
			</div>
		</article>
	</div>
</div>
<script>
(function(){
	var ac = document.getElementById('yorumYazAc');
	var form = document.getElementById('ncYorumForm');
	var mesaj = document.getElementById('yorumMesaj');
	var resim = document.getElementById('yorumGuvenlikResim');
	if (!ac || !form) return;
	function kodYenile(){ resim.src = website + 'guvenlikKodu.jpg?kod=' + Date.now(); form.gkod.value = ''; }
	ac.addEventListener('click', function(){
		ac.hidden = true;
		form.hidden = false;
		kodYenile();
		form.isim.focus();
	});
	document.getElementById('yorumKodYenile').addEventListener('click', kodYenile);
	form.addEventListener('submit', function(e){
		e.preventDefault();
		mesaj.className = 'nc-yazi__form-mesaj';
		if (!form.isim.value.trim() || !form.yorum.value.trim() || form.gkod.value.trim().length !== 6) {
			mesaj.textContent = <?php echo json_encode(_t('comment_fill'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
			mesaj.classList.add('is-hata');
			return;
		}
		var dugme = form.querySelector('button[type=submit]');
		dugme.disabled = true;
		$.ajax({
			type: 'POST',
			url: website + '?islem=yorumYaz',
			data: new FormData(form),
			dataType: 'json',
			processData: false,
			contentType: false,
			timeout: 15000,
			success: function(cevap){
				mesaj.textContent = (cevap && cevap.mesaj) ? cevap.mesaj : '';
				if (cevap && cevap.tamam) {
					mesaj.classList.add('is-tamam');
					form.reset();
				} else {
					mesaj.classList.add('is-hata');
				}
				kodYenile();
			},
			error: function(){
				mesaj.textContent = <?php echo json_encode(_t('comment_error'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
				mesaj.classList.add('is-hata');
				kodYenile();
			},
			complete: function(){ dugme.disabled = false; }
		});
	});
})();
</script>
<?php
}
?>
