<?php
// Rights kitap detayı (İngilizce): kitap detay sayfasıyla aynı düzen, satın al yerine hak iletişimi
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

function ncRightsDE($deger){
	return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8');
}

$rightsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
_dbSorgu($Db, "select * from urunler where durum='1' and rights='1' and id='".$rightsId."'");

if (mysqli_num_rows($Db) == 0) {
	echo '<div class="nc-sayfa"><div class="nc-kap"><p class="nc-blog-bos">The book you are looking for could not be found.</p></div></div>';
} else {

$Rs = mysqli_fetch_assoc($Db);
$baslik = trim((string)$Rs['rights_baslik']) !== '' ? $Rs['rights_baslik'] : $Rs['baslik'];
$aciklama = trim((string)$Rs['rights_aciklama']);

// Görseller
$ResimUrl = '';
$Resimler = '';
_dbSorgu($DbResim, "select * from urun_resimler where durum='1' and urun='".(int)$Rs['id']."' order by sira");
$resimSayisi = mysqli_num_rows($DbResim);
while ($RsResim = mysqli_fetch_assoc($DbResim)) {
	$resimYol = $url.'images/mega/'.$RsResim['resim'].'.jpg';
	if ($ResimUrl === '') $ResimUrl = $resimYol;
	$Resimler .= '<img src="'.ncRightsDE($resimYol).'" alt="" loading="lazy"'.($Resimler === '' ? ' class="is-secili"' : '').'>';
}

// Yaş grubu: "3+ Yaş" -> "Ages 3+"
$yasGrubu = '';
if (!empty($Rs['kategori'])) {
	_dbSorgu($DbKat, "select kategori from kategoriler where id='".(int)$Rs['kategori']."'");
	if ($RsKat = mysqli_fetch_assoc($DbKat)) {
		$yasGrubu = trim($RsKat['kategori']);
		if (preg_match('/^([0-9+\-\s]+)\s*Yaş$/u', $yasGrubu, $yasEslesme))
			$yasGrubu = 'Ages '.trim($yasEslesme[1]);
		elseif ($yasGrubu === 'Genç')
			$yasGrubu = 'Young Adult';
	}
}

$galeriVar = $resimSayisi >= 2;
$videoAdres = trim((string)$Rs['video']);
$videoVar = $videoAdres !== '';
$videoId = youtubeId($videoAdres);
?>
<div class="gorselBuyuk">
	<div><i class="kapat fas fa-times"></i></div>
	<i class="fa fa-chevron-left" aria-hidden="true" id="gorselBuyukGeri"></i>
	<i class="fa fa-chevron-right" aria-hidden="true" id="gorselBuyukIleri"></i>
	<div class="gorsel" style="background-image:url('<?php echo ncRightsDE($ResimUrl); ?>');"></div>
</div>
<div class="kitap-detay nc-urun nc-rights-detay">
	<div class="nc-urun__kap">
		<nav class="nc-urun__yol" aria-label="breadcrumb">
			<a href="<?=$url;?>"><i class="fas fa-home" aria-hidden="true"></i> <?php echo _t('menu_home'); ?></a>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<a href="<?=$url;?>rights/">Rights</a>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<span><?php echo ncRightsDE($baslik); ?></span>
		</nav>

		<div class="kitap-icerik nc-urun__ust">
			<div class="nc-urun__galeri">
				<div class="kitap-resmi nc-urun__kapak">
					<?php echo urunBook3D($Rs, $ResimUrl, $baslik, 'detay', false); ?>
					<span class="nc-urun__buyut" aria-hidden="true"><i class="fas fa-search-plus"></i></span>
				</div>
			</div>

			<div class="nc-urun__bilgi">
				<span class="nc-urun__rozet"><i class="fas fa-globe-europe" aria-hidden="true"></i>&nbsp;Translation rights available</span>
				<h1 class="nc-urun__baslik"><?php echo ncRightsDE($baslik); ?></h1>

				<?php if ($aciklama !== '') { ?>
				<div class="nc-rights-detay__aciklama"><?php echo $aciklama; ?></div>
				<?php } ?>

				<div class="nc-rights-detay__iletisim">
					<strong><i class="fas fa-handshake" aria-hidden="true"></i> Interested in this title?</strong>
					<span>Contact our rights department for licensing and sample materials.</span>
					<a class="nc-dugme" href="mailto:nobelkids@nobelyayin.com?subject=<?php echo rawurlencode('Rights: '.$baslik); ?>"><i class="fas fa-envelope" aria-hidden="true"></i> nobelkids@nobelyayin.com</a>
				</div>

				<div class="kitap-özellikleri nc-urun__ozellikler">
					<ul class="kitapBilgiler">
						<li><span><i class="fas fa-book" aria-hidden="true"></i>Original title</span><span><?php echo ncRightsDE($Rs['baslik']); ?></span></li>
						<?php if (trim((string)$Rs['barkod']) !== '') { ?>
						<li><span><i class="fas fa-barcode" aria-hidden="true"></i>ISBN</span><span><?php echo ncRightsDE($Rs['barkod']); ?></span></li>
						<?php } ?>
						<?php if ($yasGrubu !== '') { ?>
						<li><span><i class="fas fa-child" aria-hidden="true"></i>Age group</span><span><?php echo ncRightsDE($yasGrubu); ?></span></li>
						<?php } ?>
						<li><span><i class="fas fa-language" aria-hidden="true"></i>Original language</span><span>Turkish</span></li>
					</ul>
				</div>
			</div>

			<?php if ($galeriVar || $videoVar) { ?>
			<div class="nc-urun__alt<?php if (!($galeriVar && $videoVar)) echo ' nc-urun__alt--tek'; ?>">
				<?php if ($galeriVar) { ?>
				<div class="kitap-tanitim nc-urun__kucukler">
					<h2 class="nc-urun__bolum-baslik"><i class="fas fa-images" aria-hidden="true"></i>From the Book</h2>
					<div class="tadımlık-görüntüler"><?php echo $Resimler; ?></div>
				</div>
				<?php } ?>
				<?php if ($videoVar) { ?>
				<div class="nc-urun__video">
					<h2 class="nc-urun__bolum-baslik nc-urun__bolum-baslik--video"><i class="fab fa-youtube" aria-hidden="true"></i>Book Video</h2>
					<a class="nc-urun__video-kart<?php if ($videoId === '') echo ' nc-urun__video-kart--gorselsiz'; ?>" href="<?php echo ncRightsDE($videoAdres); ?>" target="_blank" rel="noopener noreferrer"<?php if ($videoId !== '') echo ' style="background-image:url(\'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg\');"'; ?>>
						<span class="nc-urun__video-oynat" aria-hidden="true"><i class="fas fa-play"></i></span>
						<span class="nc-urun__video-etiket"><i class="fab fa-youtube" aria-hidden="true"></i>Watch on YouTube</span>
					</a>
				</div>
				<?php } ?>
			</div>
			<?php } ?>
		</div>

		<section class="nc-urun__hakkinda nc-rights-detay__haklar">
			<h2 class="nc-urun__bolum-baslik nc-urun__bolum-baslik--hakkinda"><i class="fas fa-file-signature" aria-hidden="true"></i>Rights &amp; Permissions</h2>
			<div class="kitap-açıklama">
				<p>If you are a publishing company interested in licensing translation rights for any of our products, please feel free to contact our rights department at <a href="mailto:nobelkids@nobelyayin.com">nobelkids@nobelyayin.com</a>.</p>
				<p>For the copyright of academic publications, you can contact <a href="mailto:rights@nobelyayin.com">rights@nobelyayin.com</a>.</p>
				<p><strong>Permissions Department</strong><br>Nobel Akademik Yayıncılık<br>Kavaklıdere Mahallesi, Konur Sokak No: 52/5<br>Çankaya / Ankara</p>
			</div>
		</section>
	</div>
</div>
<script type="text/javascript">
$(".gorselBuyuk .kapat").click(function(){ $(".gorselBuyuk").fadeOut(); });
$(".kitap-resmi img").click(function(){ $(".gorselBuyuk").fadeIn(); });
var simdikiGorsel = 0;
$(".tadımlık-görüntüler img").click(function(){
	simdikiGorsel = $(this).index();
	$(".kitap-resmi .book3d").toggleClass("book3d--duz", simdikiGorsel !== 0);
	$(".kitap-resmi img").attr("src", $(this).attr("src"));
	$(".gorselBuyuk .gorsel").css("background-image", "url(" + $(this).attr("src") + ")");
	$(".tadımlık-görüntüler img").removeClass("is-secili");
	$(this).addClass("is-secili");
});
$("#gorselBuyukIleri").click(function(){
	var adet = $(".tadımlık-görüntüler img").length;
	if (!adet) return;
	simdikiGorsel = (simdikiGorsel + 1) % adet;
	$(".tadımlık-görüntüler img").eq(simdikiGorsel).trigger("click");
});
$("#gorselBuyukGeri").click(function(){
	var adet = $(".tadımlık-görüntüler img").length;
	if (!adet) return;
	simdikiGorsel = (simdikiGorsel - 1 + adet) % adet;
	$(".tadımlık-görüntüler img").eq(simdikiGorsel).trigger("click");
});
</script>
<?php
}
?>
