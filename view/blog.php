<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

function ncBlogE($deger){
	return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8');
}

function ncBlogOzet($html, $uzunluk){
	$icerik = ara('<p>', '</p>', $html);
	$metin = isset($icerik[0]) ? $icerik[0] : $html;
	$metin = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$metin), ENT_QUOTES, 'UTF-8')));
	return kisalt($metin, $uzunluk);
}

$bulutSvg = '<svg viewBox="0 0 200 100"><g fill="#fff"><circle cx="62" cy="60" r="30"/><circle cx="102" cy="44" r="38"/><circle cx="146" cy="62" r="27"/><rect x="34" y="58" width="140" height="32" rx="16"/></g></svg>';
$yildizSvg = '<svg viewBox="0 0 24 24"><path d="M12 0c1 6.5 5 10.5 12 12-7 1.5-11 5.5-12 12-1-6.5-5-10.5-12-12 7-1.5 11-5.5 12-12z" fill="currentColor"/></svg>';
$balonResim = '<img src="'.ncBlogE($url.'templates/images/tema/balon.png').'" alt="" loading="lazy">';
$kelebekResim = '<img src="'.ncBlogE($url.'templates/images/tema/kelebek.png').'" alt="" loading="lazy">';
$kagitUcakSvg = '<svg viewBox="0 0 64 40"><path d="M2 21L62 3 42 37 31 25z" fill="#fff" stroke="#6b3fa0" stroke-width="2" stroke-linejoin="round"/><path d="M31 25L62 3" stroke="#6b3fa0" stroke-width="2"/><path d="M31 25l3 10 8 2" fill="#e8dcf6" stroke="#6b3fa0" stroke-width="2" stroke-linejoin="round"/></svg>';

// Etiket filtresi (/blog/?etiket=Sanat): yazının anahtar kelimelerinde arar
$etiketFiltre = isset($_GET['etiket']) ? trim(strip_tags((string)$_GET['etiket'])) : '';
$etiketKucuk = function ($m) { return function_exists('mb_strtolower') ? mb_strtolower(trim($m), 'UTF-8') : strtolower(trim($m)); };

$vitrin = array();
_dbSorgu2($DB, "select * from blog_yazilar where durum='1' order by id desc");
while ($Rs = mysqli_fetch_assoc($DB)) {
	if ($etiketFiltre !== '') {
		$yaziEtiketleri = array_map($etiketKucuk, explode(',', (string)$Rs['tag']));
		if (!in_array($etiketKucuk($etiketFiltre), $yaziEtiketleri, true)) continue;
	}
	_dbSorgu2($DBGorsel, "select * from blog_resim where blogId='".(int)$Rs['id']."'");
	$RsGorsel = mysqli_fetch_assoc($DBGorsel);
	$kod = $RsGorsel ? $RsGorsel['kod'] : '';
	$vitrin[] = array(
		'baslik' => $Rs['baslik'],
		'seoUrl' => $Rs['seoUrl'],
		'ozet' => ncBlogOzet($Rs['aciklama'], 120),
		'tarih' => substr($Rs['olusturmaTarihi'], 0, 10),
		'gorselStandart' => $url.'images/blog/standart/'.$kod.'.jpg',
		'gorselSmall' => $url.'images/blog/small/'.$kod.'.jpg',
		'link' => $url.'blog/'.$Rs['seoUrl'].'.html',
	);
}
$vitrinOne = $etiketFiltre === '' ? array_slice($vitrin, 0, 4) : array();
?>

<div class="nc-sayfa nc-blog-sayfa">
	<div class="nc-arkaplan" aria-hidden="true">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-ust" src="<?=$url;?>templates/images/tema/cocuk-kedi.jpg" alt="">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-ust" src="<?=$url;?>templates/images/tema/kiz-fil.jpg" alt="">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-alt" src="<?=$url;?>templates/images/tema/sato.jpg" alt="" loading="lazy">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-alt" src="<?=$url;?>templates/images/tema/zurafa.jpg" alt="" loading="lazy">
	</div>
	<div class="nc-sihir nc-sihir--blog" aria-hidden="true">
		<?php for ($b = 1; $b <= 4; $b++) { ?><span class="nc-sihir__bulut nc-sihir__bulut--<?php echo $b; ?>"><?php echo $bulutSvg; ?></span><?php } ?>
		<?php for ($y = 1; $y <= 10; $y++) { ?><span class="nc-sihir__yildiz nc-sihir__yildiz--<?php echo $y; ?>"><?php echo $yildizSvg; ?></span><?php } ?>
		<?php for ($b = 1; $b <= 2; $b++) { ?><span class="nc-sihir__balon nc-sihir__balon--<?php echo $b; ?>"><?php echo $balonResim; ?></span><?php } ?>
		<span class="nc-sihir__kelebek nc-sihir__kelebek--1"><span><?php echo $kelebekResim; ?></span></span>
		<span class="nc-sihir__ucus"><span class="nc-sihir__ucak"><?php echo $kagitUcakSvg; ?></span></span>
	</div>

	<section class="nc-bolum nc-blog-sayfa__baslik">
		<div class="nc-kap">
			<div class="nc-baslik nc-baslik--orta">
				<h1><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('menu_blog'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h1>
				<p><?php echo _t('home_blog_sub'); ?></p>
			</div>
			<?php if ($etiketFiltre !== '') { ?>
			<div class="nc-blog-filtre">
				<span><?php echo _t('blog_tag'); ?>:</span>
				<strong>#<?php echo ncBlogE($etiketFiltre); ?></strong>
				<a href="<?=$url;?>blog/"><i class="fas fa-times" aria-hidden="true"></i> <?php echo _t('blog_tag_clear'); ?></a>
			</div>
			<?php } ?>
		</div>
	</section>

	<?php if (count($vitrinOne) > 0) {
		$ilk = $vitrinOne[0];
	?>
	<section class="nc-bolum nc-blog-vitrin">
		<div class="nc-kap">
			<div class="nc-blog-vitrin__kart">
				<a class="nc-blog-vitrin__buyuk" id="ncBlogVitrinBuyuk" href="<?php echo ncBlogE($ilk['link']); ?>">
					<span class="nc-blog-vitrin__gorsel" id="ncBlogVitrinGorsel" style="background-image:url('<?php echo ncBlogE($ilk['gorselStandart']); ?>');"></span>
					<span class="nc-blog-vitrin__govde">
						<time id="ncBlogVitrinTarih"><?php echo ncBlogE(tarihTR($ilk['tarih'])); ?></time>
						<strong id="ncBlogVitrinBaslik"><?php echo ncBlogE($ilk['baslik']); ?></strong>
						<p id="ncBlogVitrinOzet"><?php echo ncBlogE($ilk['ozet']); ?></p>
						<span class="nc-blog-kart__devam"><?php echo _t('blog_read_more'); ?> <i class="fas fa-arrow-right"></i></span>
					</span>
				</a>
				<ul class="nc-blog-vitrin__liste">
					<?php foreach ($vitrinOne as $i => $y) { ?>
					<li>
						<button type="button" class="nc-blog-vitrin__oge<?php if ($i === 0) echo ' is-active'; ?>"
							data-href="<?php echo ncBlogE($y['link']); ?>"
							data-gorsel="<?php echo ncBlogE($y['gorselStandart']); ?>"
							data-baslik="<?php echo ncBlogE($y['baslik']); ?>"
							data-ozet="<?php echo ncBlogE($y['ozet']); ?>"
							data-tarih="<?php echo ncBlogE(tarihTR($y['tarih'])); ?>">
							<span class="nc-blog-vitrin__kucuk" style="background-image:url('<?php echo ncBlogE($y['gorselSmall']); ?>');"></span>
							<span class="nc-blog-vitrin__satir">
								<strong><?php echo ncBlogE(kisalt($y['baslik'], 52)); ?></strong>
								<small><?php echo ncBlogE(tarihTR($y['tarih'])); ?></small>
							</span>
						</button>
					</li>
					<?php } ?>
				</ul>
			</div>
		</div>
	</section>
	<?php } ?>

	<?php if (count($vitrin) > 0) { ?>
	<section class="nc-bolum nc-blog nc-blog--liste">
		<div class="nc-kap">
			<div class="nc-baslik nc-baslik--orta nc-baslik--kucuk">
				<h2><span class="nc-renkli"><?php echo _t('home_editors_pick'); ?></span></h2>
			</div>
			<ul class="nc-blog-liste nc-blog-liste--sayfa">
				<?php foreach ($vitrin as $Rs) { ?>
				<li>
					<a class="nc-blog-kart" href="<?php echo ncBlogE($Rs['link']); ?>">
						<span class="nc-blog-kart__gorsel" style="background-image:url('<?php echo ncBlogE($Rs['gorselStandart']); ?>');"></span>
						<span class="nc-blog-kart__govde">
							<strong><?php echo ncBlogE(kisalt($Rs['baslik'], 70)); ?></strong>
							<time><?php echo ncBlogE(tarihTR($Rs['tarih'])); ?></time>
							<p class="nc-blog-kart__ozet"><?php echo ncBlogE(kisalt($Rs['ozet'], 110)); ?></p>
							<span class="nc-blog-kart__devam"><?php echo _t('blog_read_more'); ?> <i class="fas fa-arrow-right"></i></span>
						</span>
					</a>
				</li>
				<?php } ?>
			</ul>
		</div>
	</section>
	<?php } else { ?>
	<section class="nc-bolum">
		<div class="nc-kap">
			<p class="nc-blog-bos"><?php echo $etiketFiltre !== '' ? ncBlogE(_t('blog_tag_empty')) : 'Henüz blog yazısı yok.'; ?></p>
		</div>
	</section>
	<?php } ?>
</div>

<?php if (count($vitrinOne) > 0) { ?>
<script>
(function(){
	var buyuk = document.getElementById('ncBlogVitrinBuyuk');
	var gorsel = document.getElementById('ncBlogVitrinGorsel');
	var baslik = document.getElementById('ncBlogVitrinBaslik');
	var ozet = document.getElementById('ncBlogVitrinOzet');
	var tarih = document.getElementById('ncBlogVitrinTarih');
	if (!buyuk || !gorsel) return;
	document.querySelectorAll('.nc-blog-vitrin__oge').forEach(function(btn){
		function sec(){
			document.querySelectorAll('.nc-blog-vitrin__oge').forEach(function(b){ b.classList.remove('is-active'); });
			btn.classList.add('is-active');
			buyuk.href = btn.getAttribute('data-href');
			gorsel.style.backgroundImage = "url('"+btn.getAttribute('data-gorsel')+"')";
			baslik.textContent = btn.getAttribute('data-baslik');
			ozet.textContent = btn.getAttribute('data-ozet');
			tarih.textContent = btn.getAttribute('data-tarih');
		}
		btn.addEventListener('mouseenter', sec);
		btn.addEventListener('focus', sec);
		btn.addEventListener('click', function(e){ e.preventDefault(); sec(); });
	});
})();
</script>
<?php } ?>