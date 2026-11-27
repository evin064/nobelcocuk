<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<style type="text/css">

	/**/
	.kategoriler > li{
		background-position: center;
		background-size: 150%;
		background-repeat: no-repeat;
		transition: all 0.5s ease;
	}
	.kategoriler > li:hover{
		background-size: 200%;
	}
	.kategoriler > li:hover > a > div:first-child{
		background-color: rgba(0,0,0,0.38);
	}
	.kategoriler > li > a > div:first-child{
		background-color: rgba(0,0,0,0.58);transition: all 0.5s ease;
	}
	.kategoriler > li > a > div > strong{
		font-size: 18pt;
		color:#FFF;text-shadow: 0px 1px 1px #000;
	}


</style>

<?php

if(!isset($_GET['yazi']))
	die();
if(empty($_GET['yazi']))
	die();

	get('yazi');
$seoUrl=$yazi;
_dbSorgu2($DB,"select * from blog_yazilar where seoUrl='".$seoUrl."'");
if(mysqli_num_rows($DB)==0){
	echo'<div class="icerik"><div class="icerikBos">Yazı bulunamadı</div></div>';
}else{
	

$Rs=mysqli_fetch_assoc($DB);
_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
$RsGorsel=mysqli_fetch_assoc($DBGorsel);
	
	$blog=str_replace('<a ','<a target="_blank"',$Rs['blog']);
?>
<div class="sosyalMedyaFixed">

<a href="https://www.facebook.com/nobelcocukyayin/" target="_blank" class="fab fa-facebook-f"></a>
<a href="https://twitter.com/nobelcocuk" target="_blank" class="fab fa-twitter"></a>
	<a href="https://www.instagram.com/nobelcocuk/" target="_blank" class="fab fa-instagram"></a>
	<a href="#" id="yorumaGit"><i class="fas fa-comments"></i></a>
</div>
<div class="icerik">
<div class="blogAnaGorsel" style="background-image: url('<?=$url?>images/blog/standart/<?php echo $RsGorsel['kod'];?>.jpg');">
	<div class="blogBaslik"><span><?php echo $Rs['baslik'];?></span><font><i class="far fa-clock"></i> <?php echo tarihTR($Rs['olusturmaTarihi']);?></font></div>
	</div>
</div>
<div class="blog">
<div class="icerik"><strong class="blogAciklama"><?php echo $Rs['aciklama'];?></strong>
	<div class="blogSol"><p><?php echo $blog;?></p>
		
			<?php
			if(!empty($Rs['urun'])){
				echo '<div class="alakaliUrunler">';
				if(strstr($Rs['urun'],',')){
					$urunler=explode(',',$Rs['urun']);
				}else{
					$urunler[0]=$Rs['urun'];
				}
			foreach($urunler as $urun){
				_dbSorgu2($DBU,"select * from urunler where durum='1' and id='".$urun."'");
				if(mysqli_num_rows($DBU)!=0){
					
				
				$RsU=mysqli_fetch_assoc($DBU);
				_dbSorgu2($DbR,"select * from urun_resimler where urun='".$RsU['id']."'");
				$RsR=mysqli_fetch_assoc($DbR);
					
		echo'<div class="alakali-urun-item">'.kitapYoutubeIkon($RsU['video']).'<a href="'.$url.$RsU['seoUrl'].'_'.$urun.'.html"><div class="urunGorsel" style="background-image: url(\''.urunResim($RsU['seoUrl'],$urun,true).'\');"></div><span class="urunBaslik">'.$RsU['baslik'].'</span><div class="urunDugmeDiv"><font>incele</font></div></a></div>
		';		
			
					}
			}
				echo '</div>';

				}
			?>
			
		
		
	<div>
		<div class="blogSosyalMedya"></div><div class="etiketler">
		<?php
		$etiketler=explode(",",$Rs['tag']);
		foreach($etiketler as $etiket){
			echo '<a href="'.$url.'?sayfa=aramaYap&bul='.$etiket.'">'.$etiket.'</a>';
		}
		?>
		</div>
		</div>
	<div class="yorumlar">
		<strong>YORUMLAR</strong>
		<ul>
		<?php
		_dbSorgu2($DBYorum,"select * from blog_yorumlar where blogId='".$Rs['id']."'");
		if(mysqli_num_rows($DBYorum)==0)
			echo'<div class="bosVeri">Henüz yorum yapılmamış.</div>';
		else{
			while($RsYorum=mysqli_fetch_assoc($DBYorum)){
				echo'		<li>
			<div>'.$RsYorum['isim'].'</div>
			<div>'.$RsYorum['yorum'].'</div>
			</li>';
			}
		}
		?>
		

		</ul>
		</div>
		<div class="yorumYaz">
		<button class="yorumYazDugme">YORUM YAZIN</button>
			<form action="?islem=yorumYaz" method="post" id="yorumForm">
			<input type="text" name="isim" class="yorumYazIsim" placeholder="İsiminiz">
				<textarea name="yorum" class="yorumYazYorum" id="" cols="30" rows="10" placeholder="Yorumunuz..."></textarea>
				<button class="YorumGonderDugme" type="submit">Yorum Yap</button>
			</form>
			
		</div>
	</div>
	<div class="blogSag">
	<ul class="blogAlakaliYazilar">
		<strong>Diğer Yazılar</strong>
		
		<?php _dbSorgu2($DB,"select * from blog_yazilar where durum='1' order by id desc LIMIT 18");
		while($Rs=mysqli_fetch_assoc($DB)){
			_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
			$RsGorsel=mysqli_fetch_assoc($DBGorsel);
		?>
				<li><a href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html">
			<div style="background-image: url('<?=$url?>images/blog/mini/<?php echo $RsGorsel['kod'];?>.jpg');"></div>
			<div><?php echo $Rs['baslik'];?></div>
			</a></li>
			<?php
			
		}
		?>

		</ul>
	</div>
	</div>
</div>
<?php
}
?>
<script type="text/javascript">
$("#yorumaGit").click(function(){
	var scrollKonum=$('.yorumlar').offset().top-20;
	$("html, body").animate({scrollTop: scrollKonum}, 1000);	
})
	$(".yorumYazDugme").click(function(){
			$(this).hide();
		$("#yorumForm").slideDown();
	
	})
</script>
