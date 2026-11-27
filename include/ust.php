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
		<link rel="stylesheet" href="<?php echo $url;?>templates/css/uikit.min.css" />
        <script src="<?php echo $url;?>templates/js/uikit.min.js"></script>
        <script src="<?php echo $url;?>templates/js/uikit-icons.min.js"></script>
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/style.css?v=043">
		<link rel="stylesheet" type="text/css" href="<?php echo $url;?>templates/css/responsive.css?v=013">
		<script type="text/javascript" src="<?php echo $url;?>js/jquery-3.4.1.min.js"></script>
		<script type="text/javascript" src="<?php echo $url;?>js/jquery.mask.js"></script>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
		<!-- <meta name="google-site-verification" content="EygeMdjBnQ1S09mYmUpCVy321tlQzaTo1Mg-w_-i0sw" /> -->
		<meta name="google-site-verification" content="G5fI-ZYl2JQxKHbDHq1R3HUVFWQRMDiFAb90QiYv2Ak" />
	</head>


	<body>

		

		<div class="Yukleniyor"></div>
		<div class="Mesaj"></div>
		<div class="arama" style="display:none;">
		<div class="aramaKapatDiv">
			<i class="aramaKapat fas fa-times"></i>
		</div>
		<div class="aramaCubugu">
					<div class="aramaCubuguIc">
					<input type="text" name="" placeholder="Arama Yap..." id="mobilArama" arama="mobil"><i class="fas fa-search"></i>
					</div>
					<div class="aramaSonuc aramaSonuclari">
<div>	</div></div>
		</div>


		</div>
		<header>
		<div class="mobilMenuIcerik">
			<i class="fas fa-times mobilMenuKapat"></i>
			<div>
			<ul>
				<li mobilMenu="anaMenu"><a href="<?=$url;?>"><i class="fas fa-home"></i><?php echo _t('menu_home'); ?></a></li>
				<li><a href="<?php url();?>hakkimizda/"><i class="fas fa-users"></i> <?php echo _t('menu_about'); ?></a></li>
				<li><a href="<?php url();?>kitaplar/"><i class="fas fa-book"></i> <?php echo _t('menu_books'); ?></a></li>
				<!--<li><a href="<?php url();?>yazarlar/"><i class="fas fa-user"></i> Yazar - Çizer</a></li>-->
				<li><a href="<?php url();?>blog/"><i class="fas fa-feather-alt"></i> <?php echo _t('menu_blog'); ?></a></li>
				<li><a href="#"><i class="fas fa-list-ol"></i> <?php echo _t('menu_contests'); ?></a>
					<ul>
						<li>
						<a href="<?=$url?>hikaye-yarismasi/"><i class="fas fa-list-ol"></i><?php echo _t('menu_story_contest'); ?></a>
						</li>
						<li>
						<a href="<?=$url?>illustrasyon-yarismasi/"><i class="fas fa-list-ol"></i><?php echo _t('menu_illustration_contest'); ?></a>
						</li>
					</ul>
				</li>
				<li><a href="<?php url();?>iletisim/"><i class="fas fa-comments"></i> <?php echo _t('menu_contact'); ?></a></li>
				<li><a href="<?php url();?>rights/"><i class="fas fa-copyright"></i> <?php echo _t('menu_rights'); ?></a></li>
				<li class="mobil-dil-satiri"><?php echo dilSeciciHtml(); ?></li>
			</ul>
			
</div>
</div>
		<div class="mobilUst">
			<div><i class="fas fa-bars" id="mobilMenu"></i></div>
			<div>
				<div class="logo">
					<div><a href="<?=$url;?>"></a></div>
				</div>

				</div>
			<div><i class="fas fa-search mobilAramaAc"></i></div>
		</div>
		<div class="ustMenu">
			<div class="container" style="text-align:center;position:relative">
			<div class="aramaCubugu">
				<div class="aramaCubuguIc">
					<input type="text" name="" placeholder="<?php echo htmlspecialchars(_t('search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>" id="arama" arama="web"><i class="fas fa-search" id="aramaYap"></i>
					</div>
					<div class="aramaSonuc aramaSonuclari">
			<div></div>
		</div>
				</div>
<div class="ustMenuSag">
	<?php echo dilSeciciHtml(); ?>
	<div class="sosyalMedya">
		<a href="https://www.facebook.com/nobelcocukyayinlari" target="_blank" class="fab fa-facebook-f" rel="noopener noreferrer"></a>
		<a href="https://twitter.com/nobelcocuk" target="_blank" class="fab fa-twitter" rel="noopener noreferrer"></a>
		<a href="https://www.instagram.com/nobelcocuk/" target="_blank" class="fab fa-instagram" rel="noopener noreferrer"></a>
	</div>
</div>
			</div>
		</div>
		<div class="ortaMenu">
			<div class="container">
				
			</div>
		</div>
		<div class="anaMenu">
			<div class="container">
				<ul class="menuListe">
					<div class="logo">
						<div><a href="<?=$url;?>"></a></div>
					</div>
					<li>
						<i class="fas fa-home"></i><a href="<?=$url?>"><?php echo _t('menu_home'); ?></a>
					</li>
					<li>
						<i class="fas fa-home"></i><a href="<?=$url?>hakkimizda/"><?php echo _t('menu_about'); ?></a>
					</li>
					<li>
						<i class="fas fa-book"></i><a href="<?=$url?>kitaplar/"><?php echo _t('menu_books'); ?></a>
					</li>
					<!--<li>
						<i class="fas fa-pen"></i><a href="<?=$url?>yazarlar/">Yazar - Çizer</a>
					</li>-->
					
					<li>
						<i class="fas fa-paperclip"></i><a href="<?=$url?>blog/"><?php echo _t('menu_blog'); ?></a>
					</li>
					<li>
					<i class="fas fa-list-ol"></i><a href="#"><?php echo _t('menu_contests'); ?></a>
					<ul>
						<li>
						<i class="fas fa-list-ol"></i><a href="<?=$url?>hikaye-yarismasi/"><?php echo _t('menu_story_contest'); ?></a>
						</li>
						<li>
						<i class="fas fa-list-ol"></i><a href="<?=$url?>illustrasyon-yarismasi/"><?php echo _t('menu_illustration_contest'); ?></a>
						</li>
					</ul>
					</li>
					<li>
					<i class="fas fa-copyright"></i><a href="<?=$url?>rights/"><?php echo _t('menu_rights'); ?></a>
					</li>
					
					<!--<li>
						<i class="fas fa-bowling-ball"></i><a href="oyuncak.html">OYUNCAK</a>
					</li>
					<li>
						<i class="fas fa-flask"></i><a href="deneymalzemeleri.html">DENEY MALZEMELERİ</a>
					</li>
					<li>
						<i class="fas fa-star"></i><a href="coksatanlar.html">ÇOK SATANLAR</a>
					</li>-->

				</ul>
			</div>
		</div>
	</header>