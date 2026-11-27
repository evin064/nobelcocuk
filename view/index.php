<?php
//Sayfa İçerikleri
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');


_dbSorgu($DbGorsel,"select * from sayfa_gorseller_icerik where gorsel='1' and durum='1' order by id DESC");
$ilkSlider="";
if(mysqli_num_rows($DbGorsel)>0){
	while($RsGorsel=mysqli_fetch_assoc($DbGorsel)){
		$sliderUrl="";
		
		if (empty($ilkSlider))
		$ilkSlider=' style="display:block;"';
		if(!empty($RsGorsel['url']))
			$sliderUrl='<a href="'.$RsGorsel['url'].'"><img gorsel="'.$RsGorsel['seoUrl'].'.jpg" width="100%" height="auto"></a>';
			else
			$sliderUrl='<img gorsel="'.$RsGorsel['seoUrl'].'.jpg" width="100%" height="auto">';
		//if($RsGorsel['id']=="7"){
		//	if(isset($_SESSION['nobelCYy_T5c_session_id']))
		//		$anaSayfaSlider.='<li gorsel="'.$RsGorsel['seoUrl'].'.jpg">'.$sliderUrl.'</li>';
		//}else{
			$anaSayfaSlider.='<li'.$ilkSlider.'>'.$sliderUrl.'</li>';
		//}
		$ilkSlider=' style="display:none;"';	
	}
	
	echo'<ul class="AnaSayfaSlider">
	<div class="sliderUst"></div>
	<div class="SliderYukleniyor"></div>
	<div class="SliderYukleniyor"></div>
	<i class="fa fa-chevron-left" aria-hidden="true" id="SliderGeriButton"></i>
	<i class="fa fa-chevron-right" aria-hidden="true" id="SliderIleriButton"></i>
	'.$anaSayfaSlider.'
		
		
	<div class="sliderAlt"></div>
	</ul>';	
}


if($AuclasdTc){


_dbSorgu($DbGorsel,"select * from sayfa_gorseller_icerik where gorsel='1' and durum='1' order by id DESC");
if(mysqli_num_rows($DbGorsel)>0){
	while($RsGorsel=mysqli_fetch_assoc($DbGorsel)){
		$sliderUrl="";
		if(!empty($RsGorsel['url']))
			$sliderUrl='<a href="'.$RsGorsel['url'].'"></a>';
		//if($RsGorsel['id']=="7"){
		//	if(isset($_SESSION['nobelCYy_T5c_session_id']))
		//		$anaSayfaSlider.='<li gorsel="'.$RsGorsel['seoUrl'].'.jpg">'.$sliderUrl.'</li>';
		//}else{
			$anaSayfaSlider.='<li gorsel="'.$RsGorsel['seoUrl'].'.jpg" style="background-image:url(images/sliders/mega/'.$RsGorsel['seoUrl'].'.jpg);">'.$sliderUrl.'</li>';
		//}
		
	}
	echo'<ul class="AnaSayfaSlider">
	<div class="sliderUst"></div>
	<div class="SliderYukleniyor"></div>
	'.$anaSayfaSlider.'
		
		
		<i class="fa fa-chevron-left" aria-hidden="true" id="SliderGeriButton"></i>
	<i class="fa fa-chevron-right" aria-hidden="true" id="SliderIleriButton"></i>
	<div class="sliderAlt"></div>
	</ul>';	
}

}
_dbSorgu($DBV,"Select * from video where id='1'");
$RsV=mysqli_fetch_assoc($DBV);
?>

	<div class="maviCizgi maviCizgiIndex">
		
	</div>

	<div class="kitaplar">
		<div class="container">
			<div class="baslik">
				<a href="<?=$url;?>kitaplar/"><?php echo _t('home_new_releases'); ?></a>
				<hr color="#2b8f96" width="100%">
			</div>
		</div>	
	</div>
	<div class="container">
		<div class="uk-slider-container-offset" uk-slider>
	    	<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1">
	        	<ul class="uk-slider-items uk-child-width-1-3@s uk-grid">

				<?php

			_dbSorgu($Db,"select ".urunListeAlanlari()." from urunler left join olculer on olculer.id=urunler.olculer where urunler.durum='1' and yeni='1' order by id DESC LIMIT 20");
			
			while($Rs=mysqli_fetch_assoc($Db)){
				
			?>

					<li>
	                	<div class="uk-card uk-card-default">
	                    	<?php echo kitapYoutubeIkon($Rs['video']); ?>
	                    	<div class="uk-card-media-top">
	                    	<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
	                       		<img src="<?php urunResim($Rs['seoUrl'],$Rs['id']);?>" alt="<?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8');?>">
	                    	</a>
	                    	</div>
	                    	<div class="uk-card-body">
	                    	<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
	                        	<h3 class="uk-card-title"><?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?></h3>
	                    	</a>
	                    	</div>
	                	</div>
	            	</li>

<?php	} 	?>



	        	</ul>
	        	<a class="uk-position-center-left uk-position-small uk-hidden-hover" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
	        	<a class="uk-position-center-right uk-position-small uk-hidden-hover" href="#" uk-slidenav-next uk-slider-item="next"></a>
	    	</div>
    			<ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>
		</div>
	</div>

<div class="cizgi-yesil">
	<img class="yesil-cizgi" src="<?=$url?>templates/images/yesil-cizgi.png">
</div>

	<div class="kitaplar">
		<div class="container">
			<div class="baslik">
				<a href="<?=$url;?>kitaplar/"><?php echo _t('home_coming_soon'); ?></a>
				<hr color="#2b8f96" width="100%">
			</div>
		</div>	
	</div>
	<div class="container">
		<div class="uk-slider-container-offset" uk-slider>
	    	<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1">
	        	<ul class="uk-slider-items uk-child-width-1-3@s uk-grid">
				<?php

_dbSorgu($Db,"select ".urunListeAlanlari()." from urunler left join olculer on olculer.id=urunler.olculer where urunler.durum='1' and yakinda='1' order by id DESC LIMIT 20");

while($Rs=mysqli_fetch_assoc($Db)){
	
?>

		<li>
			<div class="uk-card uk-card-default">
				<?php echo kitapYoutubeIkon($Rs['video']); ?>
				<div class="uk-card-media-top">
				<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
					   <img src="<?php urunResim($Rs['seoUrl'],$Rs['id']);?>" alt="<?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8');?>">
				</a>
				</div>
				<div class="uk-card-body">
				<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
					<h3 class="uk-card-title"><?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?></h3>
				</a>
				</div>
			</div>
		</li>

<?php	} 	?>
	        	</ul>
	        	<a class="uk-position-center-left uk-position-small uk-hidden-hover" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
	        	<a class="uk-position-center-right uk-position-small uk-hidden-hover" href="#" uk-slidenav-next uk-slider-item="next"></a>
	    	</div>
    			<ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>
		</div>
	</div>

<div class="cizgi-yesil">
	<img class="yesil-cizgi" src="<?=$url?>images/urunler/yesil-cizgi.png">
</div>
<div class="youtube">
	<div class="container">
		<div class="youtube-cerceve">
			<a class="youtube-logo" href="<?=$RsV['adres']?>" target="_blank">
				<img class="logo-youtube" src="<?=$url?>images/urunler/youtube-logo.png">
				<span> | nobelcocukyayinlari</span>
				<div class="youtube-resim">
					<div class="youtube-resimSol">
						<?php
						if($RsV['gorsel']=="."){
							$Ylink=str_replace("https://www.youtube.com/watch?v=","",$RsV['adres']);
							$youtubeGorsel='http://i.ytimg.com/vi/'.$Ylink.'/mqdefault.jpg';
							
						}
						else{
							$youtubeGorsel=$url.'images/video/'.$RsV['gorsel'];
						}
						
						?>
<div style="background-image:url('<?=$youtubeGorsel?>');"><i></i></div>

					</div>
					<div class="youtube-resimSag">
<div><?=$RsV['baslik']?></div>
<font><?=$RsV['aciklama']?></font>
<button><?php echo _t('home_watch_video'); ?></button>

					</div>
				</div>
</a>
		</div>
	</div>
</div>

	<div class="kitaplar">
		<div class="container">
			<div class="baslik">
				<a href="<?=$url;?>kitaplar/"><?php echo _t('home_editors_pick'); ?></a>
				<hr color="#2b8f96" width="100%">
			</div>
		</div>	
	</div>
	<div class="container">
		<div class="uk-slider-container-offset" uk-slider>
	    	<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1">
	        	<ul class="uk-slider-items uk-child-width-1-3@s uk-grid">
				<?php

_dbSorgu($Db,"select ".urunListeAlanlari()." from urunler left join olculer on olculer.id=urunler.olculer where urunler.durum='1' and oneCikar='1' order by id DESC LIMIT 20");

while($Rs=mysqli_fetch_assoc($Db)){
	
?>

		<li>
			<div class="uk-card uk-card-default">
				<?php echo kitapYoutubeIkon($Rs['video']); ?>
				<div class="uk-card-media-top">
				<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
					   <img src="<?php urunResim($Rs['seoUrl'],$Rs['id']);?>" alt="<?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8');?>">
				</a>
				</div>
				<div class="uk-card-body">
				<a class="kitap-kart-tikla" href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html">
					<h3 class="uk-card-title"><?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?></h3>
				</a>
				</div>
			</div>
		</li>

<?php	} 	?>
	        	</ul>
	        	<a class="uk-position-center-left uk-position-small uk-hidden-hover" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
	        	<a class="uk-position-center-right uk-position-small uk-hidden-hover" href="#" uk-slidenav-next uk-slider-item="next"></a>
	    	</div>
    			<ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>
		</div>
	</div>

<div class="cizgi-mavi">
		<img class="mavi-cizgi" src="<?=$url?>images/urunler/pembe-1.jpg">
	</div>



	<div class="kitaplar">
		<div class="container">
			<div class="baslik">
				<a href="<?=$url;?>blog/"><?php echo _t('home_blog'); ?></a>
				<hr color="#2b8f96" width="100%">
			</div>
		</div>
		<div class="container">
			<div class="urunler">
				<div class="row">


				<?php _dbSorgu2($DB,"select * from blog_yazilar where durum='1' order by rand() desc LIMIT 3");
		while($Rs=mysqli_fetch_assoc($DB)){
			_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
			$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			$icerik=ara('<p>','</p>',$Rs['aciklama']);
		?>
			
			<div class="col" style="height:310px;">
						<div class="resim" style="height:150px;">
							<img src="https://www.nobelcocuk.com/images/blog/standart/<?php echo $RsGorsel['kod'];?>.jpg" width="230px">
						</div>
						<div class="aciklama">
							<a href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html"><?php echo kisalt($Rs['baslik'],60);?></a>
							<span><i><?=tarihTR($Rs['olusturmaTarihi']);?></i></span>
						</div>
					</div>

			<?php
		}?>


				
				</div>
			</div>
		</div>	
	</div>



	<div class="ortaklar">
		<div class="container">
			<div class="baslik">
				<span><?php echo _t('home_partners'); ?></span>
				<hr color="#2b8f96" width="100%">
			</div>
		</div>
		<div class="container">
			<div class="urunler">
				<div class="row">
	
			<?php
			_dbSorgu($DBIS,"SELECT * from is_ortaklari order by baslik");
			while($RsIS=mysqli_fetch_assoc($DBIS)){
				echo '
				<div class="col">
					<div class="resim">
						<img src="'.$url.'/images/isOrtaklari/'.$RsIS['logo'].'">
					</div>
					<div class="aciklama">
						<a href="">'.$RsIS['baslik'].'</a>
					</div>
				</div>';
			}
			?>
				</div>
			</div>
		</div>	
	</div>