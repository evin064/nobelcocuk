<?php
//Sayfa Üstü
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
if($sayfa=="urun"){
get('seoUrl');
_dbSorgu($DBTitle,"select * from urunler where durum='1' and seoUrl='".$seoUrl."'");
	if(mysqli_num_rows($DBTitle)!=0){
	$RsTitle=mysqli_fetch_assoc($DBTitle);
		$title=$RsTitle['baslik']." İndirimli fiyata Satın Al - Nobel Çocuk Yayınları";
	}
}
else if($sayfa=="kategori"){
get('id');
_dbSorgu($DBTitle,"select * from kategoriler where durum='1' and seoUrl='".$id."'");
	if(mysqli_num_rows($DBTitle)!=0){
	$RsTitle=mysqli_fetch_assoc($DBTitle);
		$title=$RsTitle['kategori'];
		if($RsTitle['ustKategori']!=0){
			_dbSorgu($DBTitle,"select * from kategoriler where durum='1' and id='".$RsTitle['ustKategori']."'");
			$RsTitle=mysqli_fetch_assoc($DBTitle);
			$title.=" - ".$RsTitle['kategori']." - Nobel Çocuk Yayınları";
		}else{
			$title.=" - Nobel Çocuk Yayınları";
		}
	}
}
else if($sayfa=="blogYazi" && isset($_GET['yazi'])){
	// Blog yazısı: başlık, açıklama ve anahtar kelimeler (SEO) yazının kendisinden gelir
	get('yazi');
	_dbSorgu2($DBTitle,"select baslik, aciklama, tag from blog_yazilar where durum='1' and seoUrl='".$yazi."'");
	if($RsTitle=mysqli_fetch_assoc($DBTitle)){
		$title=htmlspecialchars($RsTitle['baslik'], ENT_QUOTES, 'UTF-8')." - Nobel Çocuk Blog";
		$ozetMetin=trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$RsTitle['aciklama']), ENT_QUOTES, 'UTF-8')));
		if($ozetMetin!=='')
			$description=htmlspecialchars(kisalt($ozetMetin, 155), ENT_QUOTES, 'UTF-8');
		$etiketMetin=trim(preg_replace('/\s*,\s*/', ', ', (string)$RsTitle['tag']), ' ,');
		if($etiketMetin!=='')
			$keywords=htmlspecialchars($etiketMetin, ENT_QUOTES, 'UTF-8').', '.$keywords;
	}
}

$menuAktifGruplar = array(
	'home' => array('', 'index'),
	'about' => array('hakkimizda', 'kurumsal'),
	'books' => array('kategori', 'kategoriler', 'urun', 'bul'),
	'blog' => array('blog', 'blogYazi'),
	'contests' => array('yarisma', 'hikaye-yarismasi', 'illustrasyon-yarismasi', 'illustrasyon-yarisma-sonuclari', 'yarisma-sonuclari', 'yarisma-basvuru'),
	'rights' => array('rights', 'rightsId'),
	'application' => array('basvuru', 'basvuru-yap'),
	'contact' => array('iletisim'),
);
function menuAktif($grup){
	global $sayfa, $menuAktifGruplar;
	return in_array((string)$sayfa, $menuAktifGruplar[$grup], true) ? ' is-active' : '';
}
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8'); ?>">
	<head>
		<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-16665528872">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-16665528872');
</script>
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-205055793-1"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-205055793-1');
		</script>
		<meta charset="utf-8">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link rel="alternate" hreflang="tr" href="<?php echo $url;?>" />
		<link rel="alternate" hreflang="en" href="<?php echo $url;?>?lang=en" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?php echo $title;?></title>
		<meta name="description" content="<?php echo $description;?>">
		<meta name="keywords" content="<?php echo $keywords;?>">
		<meta name="abstract" content="<?php echo $site;?>">
		<meta name="author" content="<?php echo $site;?>">
		<meta name="content-language" content="tr">
		<meta name="pagename" content="<?php echo $sayfa;?>">
		<meta name="twitter:domain" content="<?php echo $url;?>">
		<meta property="og:site_name" content="<?php echo $site;?>"/>
		<meta http-equiv="reply-to" content="<?php echo $iletisim;?>">
		<link rel="icon" href="<?php echo $url;?>templates/images/nobelcocukIkon.png">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Nunito:wght@400;600;700;800&family=Caveat:wght@600;700&display=swap">
		<link rel="stylesheet" href="<?php echo $url;?>templates/css/uikit.min.css" />
        <script src="<?php echo $url;?>templates/js/uikit.min.js"></script>
        <script src="<?php echo $url;?>templates/js/uikit-icons.min.js"></script>
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/style.css?v=043">
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/responsive.css?v=013">
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/tema.css?v=254">
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/book3d.css?v=001">
		<script type="text/javascript" src="<?php echo $url;?>js/book3d.js?v=001"></script>
		<script type="text/javascript" src="<?php echo $url;?>js/jquery-3.4.1.min.js"></script>
		<script type="text/javascript" src="<?php echo $url;?>js/jquery.mask.js"></script>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
		<!-- <meta name="google-site-verification" content="EygeMdjBnQ1S09mYmUpCVy321tlQzaTo1Mg-w_-i0sw" /> -->
		<meta name="google-site-verification" content="G5fI-ZYl2JQxKHbDHq1R3HUVFWQRMDiFAb90QiYv2Ak" />
	</head>


	<body class="nc-tema<?php if($sayfa=='' || $sayfa=='index') echo ' nc-anasayfa'; ?>">

		<div class="Yukleniyor"></div>
		<div class="Mesaj"></div>
		<div class="arama" style="display:none;" role="dialog" aria-label="<?php echo htmlspecialchars(_t('search_button'), ENT_QUOTES, 'UTF-8'); ?>">
			<div class="aramaKapatDiv">
				<button type="button" class="aramaKapat" aria-label="<?php echo htmlspecialchars(_t('search_close'), ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-times"></i></button>
			</div>
			<div class="aramaCubugu">
				<div class="aramaCubuguIc">
					<input type="text" name="" placeholder="<?php echo htmlspecialchars(_t('search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>" id="mobilArama" arama="mobil" autocomplete="off" enterkeyhint="search"><button type="button" class="aramaCubugu__dugme" aria-label="<?php echo htmlspecialchars(_t('search_button'), ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-search"></i></button>
				</div>
				<div class="aramaSonuc aramaSonuclari"><div></div></div>
			</div>
		</div>

		<!-- Çekmece header'ın dışında: sticky header'ın z-index'i onu karartma katmanının altında bırakıyordu -->
		<div class="mobilMenuIcerik">
			<div class="nc-cekmece__ust">
				<a class="nc-cekmece__logo" href="<?=$url;?>"><img src="<?=$url;?>templates/images/logo-tema.png" alt="<?php echo htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?>" width="55" height="60" loading="lazy"></a>
				<button type="button" class="mobilMenuKapat" aria-label="<?php echo htmlspecialchars(_t('menu_close'), ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-times"></i></button>
			</div>
			<nav class="nc-cekmece__menu" aria-label="<?php echo htmlspecialchars(_t('menu_aria'), ENT_QUOTES, 'UTF-8'); ?>">
				<ul>
					<li class="<?php echo menuAktif('home'); ?>"><a href="<?=$url;?>"><i class="fas fa-home"></i><?php echo _t('menu_home'); ?></a></li>
					<li class="<?php echo menuAktif('about'); ?>"><a href="<?=$url;?>hakkimizda/"><i class="fas fa-users"></i><?php echo _t('menu_about'); ?></a></li>
					<li class="<?php echo menuAktif('books'); ?>"><a href="<?=$url;?>kitaplar/"><i class="fas fa-book"></i><?php echo _t('menu_books'); ?></a></li>
					<li class="<?php echo menuAktif('blog'); ?>"><a href="<?=$url;?>blog/"><i class="fas fa-feather-alt"></i><?php echo _t('menu_blog'); ?></a></li>
					<li class="<?php echo menuAktif('application'); ?>"><a href="<?=$url;?>basvuru-yap/"><i class="fas fa-paper-plane"></i><?php echo _t('menu_application'); ?></a></li>
					<li class="<?php echo menuAktif('contact'); ?>"><a href="<?=$url;?>iletisim/"><i class="fas fa-comments"></i><?php echo _t('menu_contact'); ?></a></li>
					<li class="<?php echo menuAktif('rights'); ?>"><a href="<?=$url;?>rights/"><i class="fas fa-star"></i><?php echo _t('menu_rights'); ?></a></li>
				</ul>
			</nav>
			<div class="nc-cekmece__dil">
				<span class="nc-cekmece__etiket"><i class="fas fa-globe-europe"></i><?php echo _t('menu_language'); ?></span>
				<?php echo dilSeciciHtml(); ?>
			</div>
			<div class="nc-sosyal nc-cekmece__sosyal">
				<a href="https://www.facebook.com/nobelcocukyayinlari" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
				<a href="https://twitter.com/nobelcocuk" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
				<a href="https://www.instagram.com/nobelcocuk/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
				<a href="https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
			</div>
		</div>

		<header class="nc-header">
		<div class="nc-header__ic nc-kap">
			<button type="button" class="nc-header__ikon nc-mobil" id="mobilMenu" aria-label="Menü"><i class="fas fa-bars"></i></button>
			<a class="nc-logo" href="<?=$url;?>" aria-label="<?php echo htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?>">
				<img src="<?=$url;?>templates/images/logo-tema.png" alt="<?php echo htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?>" width="110" height="120">
			</a>
			<button type="button" class="nc-header__ikon nc-mobil mobilAramaAc" aria-label="<?php echo htmlspecialchars(_t('search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-search"></i></button>

				<nav class="nc-menu" aria-label="Ana menü">
					<ul>
						<li class="<?php echo menuAktif('home'); ?>"><a href="<?=$url?>"><i class="fas fa-home"></i><?php echo _t('menu_home'); ?></a></li>
						<li class="<?php echo menuAktif('about'); ?>"><a href="<?=$url?>hakkimizda/"><i class="far fa-address-card"></i><?php echo _t('menu_about'); ?></a></li>
						<li class="<?php echo menuAktif('books'); ?>"><a href="<?=$url?>kitaplar/"><i class="fas fa-th-large"></i><?php echo _t('menu_books'); ?></a></li>
						<li class="<?php echo menuAktif('blog'); ?>"><a href="<?=$url?>blog/"><i class="fas fa-feather-alt"></i><?php echo _t('menu_blog'); ?></a></li>
						<li class="<?php echo menuAktif('application'); ?>"><a href="<?=$url?>basvuru-yap/"><i class="fas fa-paper-plane"></i><?php echo _t('menu_application'); ?></a></li>
						<li class="<?php echo menuAktif('rights'); ?>"><a href="<?=$url?>rights/"><i class="fas fa-star"></i><?php echo _t('menu_rights'); ?></a></li>
					</ul>
				</nav>

			<div class="nc-header__sag">
				<div class="nc-arama">
					<div class="nc-arama__kutu">
						<input type="text" name="" placeholder="<?php echo htmlspecialchars(_t('search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>" id="arama" arama="web" autocomplete="off"><i class="fas fa-search" id="aramaYap"></i>
					</div>
					<div class="aramaSonuc aramaSonuclari">
						<div></div>
					</div>
				</div>
				<?php echo dilSeciciHtml(); ?>
			</div>
		</div>
		</header>
