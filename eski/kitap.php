<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Kitap</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>

<body>

<?PHP
	$getid = round(mysql_real_escape_string($_GET['id']));
	if($getid>99999)
	die();
	$kitap = mysql_fetch_array(mysql_query(" SELECT * FROM urunler WHERE id = '$getid' "));

?>

<!-- Breadcrumb -->
<div class="breadcrumb">
	<div class="breadcrumb-line">
		<a href="index.php?page=anasayfa"><div class="breadcrumb-home"><img src="img/site/home-icon.png" width="15" /></div></a>
		<a href="index.php?page=kategori"><div class="breadcrumb-name">KİTAPLAR</div></a>
		<?PHP
			$getid = round(mysql_real_escape_string($_GET['id']));
			$kat = mysql_fetch_array( mysql_query(" SELECT * FROM urunler INNER JOIN kategoriler ON urunler.kategori = kategoriler.kategori_id WHERE id = '$getid' ") );
			echo '<a href="index.php?page=kategori&id='.$kat['kategori_id'].'"><div class="breadcrumb-name">'.$kat['kategori_adi'].'</div></a>';
			echo '<a href="#"><div class="breadcrumb-name">'.$kitap['urunadi'].'</div></a>';
		?>
    </div>
</div>


<!-- Book Detail -->
<div class="bookdetail">

	<div class="bookdetail-left">
		<div class="bookdetail-image"><img src="img/urunler/<?PHP echo $kitap['gorsel']; ?>" width="340" alt="<?PHP echo $kitap['urunadi'] ?>" /></div>
        <div class="bookdetail-info">
		<div class="bookdetail-info-row"><br><a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(location.href), 'facebook-share-dialog', 'width=626,height=436'); return false;"><i class="fa fa-facebook"> Facebookta Paylaş</i></a> | <a href="https://twitter.com/share" target="_blank" data-url="<?PHP echo "http://dummiestr.com/index.php?page=kitap&id=".$kitap['id']; ?>"  data-lang="tr" ><i class="fa fa-twitter"> Tweetle</i></a><br></div>
        	<div class="bookdetail-info-title">BİLGİLENDİRME</div>
			 
			<?PHP
			
			if($kitap['yazar']!="")
			{
				$yazar = $kitap['yazar'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Yazar</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$yazar.'</b></div>
				</div>
				');
			}
			if($kitap['ilkeditor']!="")
			{
				$ilkeditor = $kitap['ilkeditor'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Editör</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$ilkeditor.'</b></div>
				</div>
				');
			}
			if($kitap['editor']!="")
			{
				$editor = $kitap['editor'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Çeviri Editörü</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$editor.'</b></div>
				</div>
				');
			}
			if($kitap['ceviren']!="")
			{
				$ceviren = $kitap['ceviren'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Çeviren</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$ceviren.'</b></div>
				</div>
				');
			}
			if($kitap['basimyili']!="")
			{
				$basimyili = $kitap['basimyili'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Yayın Tarihi</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$basimyili.'</b></div>
				</div>
				');
			}
			if($kitap['sayfasayisi']!="")
			{
				$sayfasayisi = $kitap['sayfasayisi'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Sayfa Sayısı</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$sayfasayisi.'</b></div>
				</div>
				');
			}
			if($kitap['baskisayisi']!="")
			{
				$baskisayisi = $kitap['baskisayisi'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Baskı Sayısı</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$baskisayisi.'</b></div>
				</div>
				');
			}
			if($kitap['kategori_id']!="")
			{
				$kategori_id = $kitap['kategori_id'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Kategori</div>
					<div class="bookdetail-info-row-right" align="right"><b><a href="index.php?page=kategori&id='.$kat['kategori_id'].'">'. $kat['kategori_adi'].'</a></b></div>
				</div>
				');
			}
			if($kitap['ebat']!="")
			{
				$ebat = $kitap['ebat'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">Ebatı</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$ebat.'</b></div>
				</div>
				');
			}
			if($kitap['isbn']!="")
			{
				$isbn = $kitap['isbn'];
				echo('
				<div class="bookdetail-info-row">
					<div class="bookdetail-info-row-left">ISBN</div>
					<div class="bookdetail-info-row-right" align="right"><b>'.$isbn.'</b></div>
				</div>
				');
			}
			?>
            <div class="bookdetail-info-bottom"></div>
        </div>
    </div>
    
    
    <div class="bookdetail-content">
    	<div class="bookdetail-title"><?PHP echo $kitap['urunadi']; ?></div>
       	<div class="bookdetail-description"><?PHP echo $kitap['aciklama']; ?></div>
		<div class="bookdetail-description">
			<?PHP
				$duyurux = mysql_fetch_array(mysql_query(" SELECT * FROM duyurular WHERE urunid = '$getid' "));
				if($duyurux['id']!="")	echo '<i class="fa fa-file-text"></i> <a href="http://dummiestr.com/index.php?page=blog&id='.$duyurux['id'].'">'.$duyurux['baslik'].' okumak için tıklayın </a>';
			?>
		</div>
    	<div class="bookdetail-price">
        	<div class="bookdetail-price-left" align="center">
				<del><?PHP echo $kitap['listefiyati']; ?> TL</del>
            </div>
        	<div class="bookdetail-price-right" align="center">
            <?PHP echo $kitap['fiyat']; ?> TL <br />
				
				<?php
				if($kitap['durumu']==3){
					echo '<div class="bookdetail-price-button">TÜKENDİ</div>';
				}
				else{
					echo '<a href="'.$kitap['url'].'" target="_blank"><div class="bookdetail-price-button">İNDİRİMLİ SATIN AL</div></a>';
				}
				?>
				
            
            </div>
        </div>  
        
    </div>
    
    
    <div class="edit2"></div>
</div>



<!-- Showcase -->
<div class="showcase">
	<div class="showcase-title">
		<div class="showcase-title-left">BENZER ÜRÜNLER</div>
    </div>
    
    <div class="showcase-content">
	<?PHP

		$kate =	$kitap['kategori'];
		$tavsiye_query = mysql_query(" SELECT * FROM urunler WHERE kategori = '$kate' ORDER BY id DESC LIMIT 4 ");
		while($tavsiye = mysql_fetch_array($tavsiye_query))
		{
			echo('
			<div class="showcase-product">
				<a href="index.php?page=kitap&id='.$tavsiye['id'].'">
				<div class="showcase-product-img"><img src="img/urunler/'.$tavsiye['gorsel'].'" width="165" height="220" alt="'.$tavsiye['urunadi'].'" /></div>
				<div class="showcase-product-title" align="center">'.$tavsiye['urunadi'].'</div>
				<div class="showcase-product-price" align="center"><img src="img/site/bookicon.png" width="15" />&nbsp; '.$tavsiye['fiyat'].' TL</div>
				</a>
			</div>
			
			');
		}
	?>
    </div>
    
	<div class="edit2"></div>  
</div>

</body>
</html>