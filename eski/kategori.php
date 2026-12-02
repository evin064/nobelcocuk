<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Kategori</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>

<body>

<!-- Breadcrumb -->
<div class="breadcrumb">
	<div class="breadcrumb-line">
		<a href="index.php?page=anasayfa"><div class="breadcrumb-home"><img src="img/site/home-icon.png" width="15" /></div></a>
		<a href="index.php?page=kategori"><div class="breadcrumb-name">KİTAPLAR</div></a>
		<?PHP
			$getid = round(mysql_real_escape_string($_GET['id']));
			if($getid>99999)
				die();
			$araid = mysql_real_escape_string($_GET['ara']);
			if(strlen($araid)>60)
				die();
			
			if($getid=="" && $araid=="")
			{
				$kategoribaslik = "Kitaplar";
			}
			else
			{
				if($getid=="soncikanlar")
				{
					echo '<a href="index.php?page=kategori&id=soncikanlar"><div class="breadcrumb-name">Son Çıkanlar</div></a>';
					$kategoribaslik = "Son Çıkanlar";
				}
				else if($getid=="tavsiyeler")
				{
					echo '<a href="index.php?page=kategori&id=tavsiyeler"><div class="breadcrumb-name">Editörün Tavsiyesi</div></a>';
					$kategoribaslik = "Editörün Tavsiyesi";
				}
				else if($araid == "")
				{
					$kat = mysql_fetch_array(mysql_query(" SELECT * FROM kategoriler WHERE kategori_id = '$getid' "));
					echo '<a href="index.php?page=kategori&id='.$kat['kategori_id'].'"><div class="breadcrumb-name">'.$kat['kategori_adi'].'</div></a>';
					$kategoribaslik = $kat['kategori_adi'];
				}
			}
			
			if($araid!="")
			{	$araid = str_replace("%"," ",$araid);
				echo '<a href=""><div class="breadcrumb-name">'.$araid.'</div></a>';
				$kategoribaslik = '"'.$araid.'" kelimesiyle ilgili sonuçlar:';
			}
			
		?>
    </div>
</div>

<!-- Kategoriler -->
<div class="kategoriler">
	<div class="kategori-title">
		<div class="bookdetail-title"> <?PHP echo $kategoribaslik; ?> </div>
    </div>
    
    <div class="kategori-left" >
		<?PHP
			$kat_query = mysql_query(" SELECT * FROM kategoriler ORDER BY kategori_sira ASC ");
			while($kat = mysql_fetch_array($kat_query))
			{
				echo('<div class="kategori-line"><a href="index.php?page=kategori&id='.$kat['kategori_id'].'"><div class="kategori-button">'.$kat['kategori_adi'].'</div></a></div>');
			}
		?>
		<div class="kategori-line"><a href="index.php?page=kategori&id=soncikanlar"><div class="kategori-button">SON ÇIKANLAR</div></a></div>
		<div class="kategori-line"><a href="index.php?page=kategori&id=tavsiyeler"><div class="kategori-button">EDİTÖRÜN TAVSİYESİ</div></a></div>
    </div>
    
    <div class="kategori-right" >
		<?PHP
			
			$getid = round(mysql_real_escape_string($_GET['id']));
			$araid = mysql_real_escape_string($_GET['ara']);
			
			if($getid=="" && $araid=="")	$urun_query = mysql_query(" SELECT * FROM urunler ");			
			else
			{
				if($getid=="soncikanlar")	$urun_query = mysql_query(" SELECT * FROM urunler WHERE vitrin = '1' ");
				else if($getid=="tavsiyeler")	$urun_query = mysql_query(" SELECT * FROM urunler WHERE durumu = '4' ORDER BY id DESC ");
				else	$urun_query = mysql_query(" SELECT * FROM urunler WHERE kategori = '$getid' ");
				
			}
			
			if($araid!="")
			{
				$araid2 = mb_strtoupper($araid,"UTF-8");	
				$urun_query = mysql_query(" SELECT * FROM urunler WHERE urunadi LIKE '%$araid%' OR urunadi LIKE '%$araid2%' ORDER BY RAND() ");			
			}
			
			
			while($urun = mysql_fetch_array($urun_query))
			{
				echo('
				<div class="showcase-product">
					<a href="index.php?page=kitap&id='.$urun['id'].'">
					<div class="showcase-product-img"><img src="img/urunler/'.$urun['gorsel'].'" width="165" height="220" /></div>
					<div class="showcase-product-title" align="center">'.$urun['urunadi'].'</div>
					<div class="showcase-product-price" align="center"><img src="img/site/bookicon.png" width="15" />&nbsp; '.$urun['fiyat'].' TL</div>
					</a>
				</div>
				');
			}

		?>
        <div class="edit2"></div>
    </div>
    
	
    <div class="kategori-sayfalama">
		
    </div>
    
	<div class="edit2"></div>  
    
</div>

</body>
</html>