
<!-- Slider -->
<div class="wide-container">
    <div id="slides">
      <ul class="slides-container">
	  <?PHP
		$manset_query = mysql_query(" SELECT id,gorsel FROM manset");
		while($manset = mysql_fetch_array($manset_query))
		{
			echo('<li><img src="img/slider/'.$manset['gorsel'].'" alt="'.$manset['baslik'].'"></li>');
		}
	  ?>
      </ul>

      <nav class="slides-navigation">
        <a href="#" class="next"><img src="img/site/slider-right.png" width="30"></a>
        <a href="#" class="prev"><img src="img/site/slider-left.png" width="30"></a>
      </nav>
    </div>
</div>

  
<!-- Newsletter -->
<div class="newsletter">
	<div class="newsletter-center">
    <form class="defaultform" name="bultenform" method="POST">
    	<div class="newsletter-text bultenAboneligi"><font>E-Posta</font><font> Bülteni</font></div>
       	<div class="newsletter-text"><input class="newsletter-input" type="text" name="eposta" value="E-posta adresini gir." onfocus="if(this.beenchanged!=true){ this.value = ''}" onblur="if(this.beenchanged!=true) { this.value='E-posta adresini gir.' }" onchange="this.beenchanged = true;" /></div>
        <div class="newsletter-text"><input class="newsletter-button" name="epostakaydet" type="submit" value="KAYDET"  /></div>
	</form>
	<?PHP
	if(isset($_POST['epostakaydet']))
	{
		$eposta = mysql_real_escape_string($_POST['eposta']);
		$ip =  $_SERVER['REMOTE_ADDR'];
		mysql_query(" INSERT INTO bulten(eposta,ip) VALUES('$eposta','$ip') ");
		echo '<script>alert("E-postanız kaydedilmiştir. Teşekkürler.");</script>';
	}
  ?>
  </div>
</div>


<!-- Showcase -->
<div class="showcase">
	<div class="showcase-title">
		<div class="showcase-title-left">SON ÇIKANLAR</div>
    	<a href="index.php?page=kategori&id=soncikanlar"><div class="showcase-title-right">TÜMÜNÜ GÖRÜNTÜLE</div></a>
    </div>
	
	<div class="showcase-content">
	<?PHP
		$vitrin_query = mysql_query(" SELECT * FROM urunler WHERE vitrin = '1' ORDER BY id DESC LIMIT 8 ");
		while($vitrin = mysql_fetch_array($vitrin_query))
		{
			echo('
			<div class="showcase-product">
				<a href="index.php?page=kitap&id='.$vitrin['id'].'">
				<div class="showcase-product-img"><img src="img/urunler/'.$vitrin['gorsel'].'" width="165" height="220" /></div>
				<div class="showcase-product-title" align="center">'.$vitrin['urunadi'].'</div>
				<div class="showcase-product-price" align="center"><img src="img/site/bookicon.png" width="15" />&nbsp; '.$vitrin['fiyat'].' TL</div>
				</a>
			</div>
			
			');
		}
	?>
    </div>
    
	<div class="edit2"></div>  
</div>





<!-- Showcase -->
<div class="showcase">
	<div class="showcase-title">
		<div class="showcase-title-left">EDİTÖRÜN TAVSİYESİ</div>
    	<a href="index.php?page=kategori&id=tavsiyeler"><div class="showcase-title-right">TÜMÜNÜ GÖRÜNTÜLE</div></a>
    </div>
    
    <div class="showcase-content">
	<?PHP
		$tavsiye_query = mysql_query(" SELECT * FROM urunler WHERE durumu = '4' ORDER BY id DESC LIMIT 8 ");
		while($tavsiye = mysql_fetch_array($tavsiye_query))
		{
			echo('
			<div class="showcase-product">
				<a href="index.php?page=kitap&id='.$tavsiye['id'].'">
				<div class="showcase-product-img"><img src="img/urunler/'.$tavsiye['gorsel'].'" width="165" height="220" /></div>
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


<!-- Banner -->
<div class="banner">
	<?PHP
		$banner = mysql_fetch_array(mysql_query(" SELECT * FROM banner WHERE id = 1 "));
		echo('<a href="'.$banner['url'].'" target="_blank"><img src="img/banner/'.$banner['gorsel'].'" /></a> ');
	?>
</div>