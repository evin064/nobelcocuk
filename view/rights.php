<?php
// Rights: çeviri haklarıyla ilgilenen yabancı yayıncılar için kitap kataloğu (İngilizce)
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

function ncRightsE($deger){
	return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8');
}

// Kök kategori (1) ve 3 kata kadar alt kategorilerindeki kitaplar
$kategoriIdler = array(1);
$sinir = array(1);
for ($kat = 0; $kat < 3 && count($sinir) > 0; $kat++) {
	_dbSorgu($DBAlt, "select id from kategoriler where durum='1' and ustKategori in (".implode(',', array_map('intval', $sinir)).")");
	$sinir = array();
	while ($RsAlt = mysqli_fetch_assoc($DBAlt)) {
		$kategoriIdler[] = (int)$RsAlt['id'];
		$sinir[] = (int)$RsAlt['id'];
	}
}
$kosul = "durum='1' and rights='1' and kategori in (".implode(',', $kategoriIdler).")";

$sayfaBoyu = 30;
$sayfaNo = isset($_GET['s']) ? max(1, (int)$_GET['s']) : 1;
_dbSorgu($DBToplam, "select count(*) adet from urunler where ".$kosul);
$toplam = (int)mysqli_fetch_assoc($DBToplam)['adet'];
$toplamSayfa = max(1, (int)ceil($toplam / $sayfaBoyu));
if ($sayfaNo > $toplamSayfa) $sayfaNo = $toplamSayfa;
_dbSorgu($DB, "select id, seoUrl, baslik, rights_baslik, video from urunler where ".$kosul." order by coalesce(nullif(rights_baslik, ''), baslik) LIMIT ".(($sayfaNo - 1) * $sayfaBoyu).",".$sayfaBoyu);
?>
<div class="nc-sayfa nc-rights-sayfa">
	<div class="nc-arkaplan" aria-hidden="true">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-ust" src="<?=$url;?>templates/images/tema/cocuk-kedi.jpg" alt="">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-ust" src="<?=$url;?>templates/images/tema/kiz-fil.jpg" alt="">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sol-alt" src="<?=$url;?>templates/images/tema/sato.jpg" alt="" loading="lazy">
		<img class="nc-arkaplan__resim nc-arkaplan__resim--sag-alt" src="<?=$url;?>templates/images/tema/zurafa.jpg" alt="" loading="lazy">
	</div>

	<section class="nc-bolum nc-rights__ust">
		<div class="nc-kap">
			<div class="nc-baslik nc-baslik--orta">
				<h1><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli">Rights</span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h1>
				<p>If you are a publishing company interested in licensing translation rights for any of our products, please feel free to contact our rights department.</p>
			</div>

			<div class="nc-rights__kartlar">
				<a class="nc-rights__kart nc-rights__kart--mor" href="mailto:nobelkids@nobelyayin.com">
					<span class="nc-rights__ikon" aria-hidden="true"><i class="fas fa-language"></i></span>
					<strong>Translation Rights</strong>
					<span>For licensing translation rights of our children's books, contact our rights department:</span>
					<em><i class="fas fa-envelope" aria-hidden="true"></i> nobelkids@nobelyayin.com</em>
				</a>
				<a class="nc-rights__kart nc-rights__kart--mavi" href="mailto:rights@nobelyayin.com">
					<span class="nc-rights__ikon" aria-hidden="true"><i class="fas fa-graduation-cap"></i></span>
					<strong>Academic Publications</strong>
					<span>For the copyright of academic publications, you can contact the following e-mail address:</span>
					<em><i class="fas fa-envelope" aria-hidden="true"></i> rights@nobelyayin.com</em>
				</a>
				<div class="nc-rights__kart nc-rights__kart--turuncu">
					<span class="nc-rights__ikon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
					<strong>Permissions Department</strong>
					<span>Nobel Akademik Yayıncılık<br>Kültür Mah. Kızılırmak Sok. No:74/1-2<br>Kocatepe Kültür Merkezi<br>Kızılay - Çankaya / Ankara</span>
				</div>
			</div>
		</div>
	</section>

	<section class="nc-bolum nc-rights__kitaplar">
		<div class="nc-kap">
			<div class="nc-baslik nc-baslik--orta nc-baslik--kucuk">
				<h2><span class="nc-renkli">Our Books</span></h2>
				<?php if ($toplam > 0) { ?><p><?php echo $toplam; ?> titles available for licensing</p><?php } ?>
			</div>

			<?php if ($toplam == 0) { ?>
			<p class="nc-blog-bos">No titles available at the moment.</p>
			<?php } else { ?>
			<div class="nc-rights__liste">
				<?php while ($Rs = mysqli_fetch_assoc($DB)) {
					$rightsBaslik = trim((string)$Rs['rights_baslik']) !== '' ? $Rs['rights_baslik'] : $Rs['baslik'];
					$rightsLink = $url.'rights-'.(int)$Rs['id'].'/';
					$kapakResim = ncRightsE(urunResim($Rs['seoUrl'], $Rs['id'], true, 'default'));
				?>
				<div class="row yazar-kitap">
					<div class="col">
						<div class="yazar-kitap-resim">
							<div class="kitap-kapak-sarmal">
								<a href="<?php echo ncRightsE($rightsLink); ?>" class="yazar-kitap-gorsel-link" title="<?php echo ncRightsE($rightsBaslik); ?>"><img src="<?php echo $kapakResim; ?>" alt="<?php echo ncRightsE($rightsBaslik); ?>" loading="lazy"></a>
								<?php echo kitapYoutubeIkon($Rs['video']); ?>
							</div>
						</div>
						<div class="yazar-kitap-aciklama">
							<b><a href="<?php echo ncRightsE($rightsLink); ?>"><?php echo ncRightsE($rightsBaslik); ?></a></b>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>

			<?php if ($toplamSayfa > 1) { ?>
			<nav class="nc-sayfalama" aria-label="Pages">
				<?php if ($sayfaNo > 1) { ?><a href="<?=$url;?>rights/?s=<?php echo $sayfaNo - 1; ?>" aria-label="Previous"><i class="fas fa-chevron-left"></i></a><?php } ?>
				<?php for ($i = 1; $i <= $toplamSayfa; $i++) { ?>
					<?php if ($i == $sayfaNo) { ?><span class="is-active"><?php echo $i; ?></span><?php } else { ?><a href="<?=$url;?>rights/?s=<?php echo $i; ?>"><?php echo $i; ?></a><?php } ?>
				<?php } ?>
				<?php if ($sayfaNo < $toplamSayfa) { ?><a href="<?=$url;?>rights/?s=<?php echo $sayfaNo + 1; ?>" aria-label="Next"><i class="fas fa-chevron-right"></i></a><?php } ?>
			</nav>
			<?php } ?>
			<?php } ?>
		</div>
	</section>
</div>
