<?php
//Ürünler
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<div class="icerikDis kategoriler">
<?php ncUst('Yazarlar ve Çizerler', 'Kitaplarımızı yazan ve resimleyenler', 'demlik.png', 'yesil'); ?>
<?php

	_dbSorgu($DBToplam,"select * from yazarlar where durum='1' order by isim");
	if(mysqli_num_rows($DBToplam)==0)
		echo '<div class="urunYok">Sonuç bulunamadı</div>';
	else{
	?>

    <div class="kitaplarımız">
        <div class="container">
        	<div class="row">
        		
        		<div class="col">
        			<div class="k-kitaplar">
					<div class="yazar-kitapları">
						<div class="yazarın-kitapları">
						<div style="overflow:hidden;">
							<div class="baslik kitaplar">
								<strong style="margin-bottom:20px;">Yazarlar</strong>
							</div>



							<?php
		//$SayfaSayisi=post('SayfaSayisi');
		$SayfaSonuc=150;
		if(isset($_GET['s']))
			$SayfaSayisi=$_GET['s'];
		else
			$SayfaSayisi=1;
		
		$sirala='isim';
		if($ss==1)
			$sirala='isim';
		else if($ss==2)
			$sirala='isim';
		else if($ss==3)
			$sirala='isim';
		
		
		$SorguLimit=" LIMIT ".$SayfaSonuc*($SayfaSayisi-1).",".$SayfaSonuc;
			_dbSorgu($DB,"select * from yazarlar where durum='1' and yazar='1' order by ".$sirala.$SorguLimit);
			while($Rs=mysqli_fetch_assoc($DB)){
				$urunId=$Rs['id'];
			_dbSorgu($DBGorsel,"select * from urun_resimler where urun='$urunId'");
				$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			?>
				<a href="<?php echo $url;?><?php echo 'yazar/'.$Rs['seo'];?>/" class="yazarlar" style="height:250px;">
				<div class="yazarGorsel" style="background-image:url(<?php echo $url.'images/yazarlar/'.$Rs['gorsel'];?>);"></div>
				<div class="yazarIsim"><b><?php echo $Rs['isim'];?></b></div>
								
							</a>


			
<?php
}
?>
</div>

<div style="overflow:hidden;">
<div class="baslik kitaplar" style="margin:50px 0px;">
								<strong style="margin-bottom:20px;">Çizerler</strong>
							</div>

							<?php
		//$SayfaSayisi=post('SayfaSayisi');
		$SayfaSonuc=150;
		if(isset($_GET['s']))
			$SayfaSayisi=$_GET['s'];
		else
			$SayfaSayisi=1;
		
		$sirala='isim';
		if($ss==1)
			$sirala='isim';
		else if($ss==2)
			$sirala='isim';
		else if($ss==3)
			$sirala='isim';
		
		
		$SorguLimit=" LIMIT ".$SayfaSonuc*($SayfaSayisi-1).",".$SayfaSonuc;
			_dbSorgu($DB,"select * from yazarlar where durum='1' and cizer='1' order by ".$sirala.$SorguLimit);
			while($Rs=mysqli_fetch_assoc($DB)){
				$urunId=$Rs['id'];
			_dbSorgu($DBGorsel,"select * from urun_resimler where urun='$urunId'");
				$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			?>
				<a href="<?php echo $url;?><?php echo 'yazar/'.$Rs['seo'];?>/" class="yazarlar" style="height:250px;">
				<div class="yazarGorsel" style="background-image:url(<?php echo $url.'images/yazarlar/'.$Rs['gorsel'];?>);"></div>
				<div class="yazarIsim"><b><?php echo $Rs['isim'];?></b></div>
								
							</a>


			
<?php
}
?>					
</div>
						</div>
					</div>
				</div>
        			</div>
        		</div>
        	</div>
        </div>
    </div>



	<div class="liste">


		
					<div class="listele">
		<ul id="urunler">

			
			
			</ul>
			</div>
		
		
			<?php
		$_fGet="";
		if($id=="en-yeniler"){
			if(isset($sayfaMarka))
				$RsKategori['seoUrl']=$seoUrl."-urunleri";
			else
				$RsKategori['seoUrl']="en-yeniler";
		}
			
		if(isset($_GET['f']))
			$_fGet="&f=".$_GET['f'];
			$toplamSayfa=round(mysqli_num_rows($DBToplam)/$SayfaSonuc);
		if(isset($_GET['ss']))
			$ssSayfa='&ss='.$_GET['ss'];
		
			if($toplamSayfa>1){
				if($SayfaSayisi>1){
					$oncekiSayfa=$url.$RsKategori['seoUrl'].'/?s='.($SayfaSayisi-1).$_fGet;
				}
				else
					$oncekiSayfa="#";
				
				
				echo '<ul class="listeAlt">
		<li><a href="'.$oncekiSayfa.'">< Önceki</a></li>';
			$sayfafor=$toplamSayfa;

				if($SayfaSayisi>8){
					$iSayfaSayisi=$SayfaSayisi-8;
				}
				else
					$iSayfaSayisi=0;
					
				if($toplamSayfa>18){
				
					if($iSayfaSayisi>0)
						$sayfafor=$SayfaSayisi+8;
					else
					$sayfafor=(18-$iSayfaSayisi);			
				}
				if($sayfafor+8>$toplamSayfa)
					$sayfafor=$toplamSayfa;
				//echo 'Toplam Sayfa Sayısı:'.$toplamSayfa.' sayfa Sayısı: '.$SayfaSayisi.'-iSayfaSayisi: '.$iSayfaSayisi.'-- sayfafor: '.$sayfafor.'<br> $i='.$iSayfaSayisi.'(\'$iSayfaSayisi\'); $i<'.$sayfafor.'(\'$sayfafor\') $i++<br>';
			for($i=$iSayfaSayisi; $i<$sayfafor; $i++){
				$listSelected="";
				$iUrl=$url.'yazarlar/?s='.($i+1).$ssSayfa.$_fGet;
				if($SayfaSayisi==($i+1)){
					$listSelected=" class=\"listSelected\"";
					$iUrl='#';
				}
					
			echo'<li'.$listSelected.'><a href="'.$iUrl.'">'.($i+1).'</a></li>';	
			}
				
				if($SayfaSayisi<$toplamSayfa){
					$oncekiSayfa=$url.'yazarlar/?s='.($SayfaSayisi+1).$_fGet;
				}
				else
					$oncekiSayfa="#";
				
		echo '		<li><a href="'.$oncekiSayfa.'">Sonraki ></a></li>
		</ul>';
				}
			?>

	</div>
	<?php
	}?>
</div>

<script type="text/javascript">
//	window.onload = function () {

  //};
</script>