<?php
//Ürünler
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
get('id');
$yolUrl=null;
$seoUrl=$id;
$tumKitaplar=false;
if($id!="en-yeniler")
$id=_kategoriId($id);
if(empty($id)){
	$id=1;
	_dbSorgu($DBKokAlt,"select id from kategoriler where durum='1' and ustKategori='1' limit 1");
	$tumKitaplar=(mysqli_num_rows($DBKokAlt)==0);
}
if(empty($id))
die('<div class="icerikDis"><div class="urunYok">'._t('category_not_found').'</div></div>');
$sayfaYolu=$id;
	if($id=="en-yeniler" && isset($_GET['seoUrl'])){
		get('seoUrl');
		_dbSorgu($DBMarkaListe,"select * from markalar where seoUrl='".$seoUrl."' order by marka");
		$RsMarkaListe=mysqli_fetch_assoc($DBMarkaListe);
		$sayfaMarka=$RsMarkaListe['id'];
		$sayfaYolu=$RsMarkaListe['marka']." Ürünleri";
		$yolUrl=$seoUrl."-urunleri";
	}
?>
<!--<li><i class="far fa-check-square"></i>Degerler1</li>-->
<div class="icerikDis kategoriler">
<?php
if (!empty($RsMarkaListe['marka']) && $RsMarkaListe['indirim'] > 0){ echo '
	<div class="indirimBaslik">
	Tüm "'.$RsMarkaListe['marka'].'" markalı ürünlerde <font>%'.$RsMarkaListe['indirim'].' indirim</font></div>';
	}
	//echo $_GET['seoUrl'];

	$kategoriFiltreIdleri=array();
	if(isset($_GET['f'])){
		get('f');
		if(strstr($f,'_')){
			$aramaDegerBol=explode("_",$f);
			foreach($aramaDegerBol as $a){
				$aramaDeger=str_replace("|","",$a);
				$aramaDigerKontrol=explode("=",$aramaDeger);
				if($aramaDigerKontrol[0]=="marka")
					$ozellikSorgu.=" and marka = '"._marka2($aramaDigerKontrol[1])."'";
				else if($aramaDigerKontrol[0]=="stok"){
					if($aramaDigerKontrol[1]=="yok")
						$ozellikSorgu.=" and stok = '0'";
					else
						$ozellikSorgu.="";
				}
				else if($aramaDigerKontrol[0]=="fiyat"){
					
					$filtreFiyat=explode('-',$aramaDigerKontrol[1]);
					
					if(count($filtreFiyat)==2){
						if(round($filtreFiyat[0]) > 0 && round($filtreFiyat[1]) > 0){
							$ozellikSorgu.=" and satisFiyati >= ".round($filtreFiyat[0])." and satisFiyati <= ".round($filtreFiyat[1]);
							$minFiyat=round($filtreFiyat[0]);
							$maxFiyat=round($filtreFiyat[1]);
						}
						else if(round($filtreFiyat[0])==0){
							$ozellikSorgu.=" and satisFiyati <= ".round($filtreFiyat[1]);
							$maxFiyat=round($filtreFiyat[1]);
						}
						else if(round($filtreFiyat[1]) == 0){
							$ozellikSorgu.=" and satisFiyati >= ".round($filtreFiyat[0]);
							$minFiyat=round($filtreFiyat[0]);
						}
						if(round($filtreFiyat[0]) > 0 || round($filtreFiyat[1]) > 0)
							$fiyatDugmeDurum= ' style="display:block;"';
					}
					
				}
				else if($aramaDigerKontrol[0]=="kategori"){
					$katFiltreId=_kategoriId($aramaDigerKontrol[1]);
					if(!empty($katFiltreId))
						$kategoriFiltreIdleri[]=$katFiltreId;
				}
				else
				$ozellikSorgu.=" and ozellikler like '%".$aramaDigerKontrol[0]."=%".$aramaDigerKontrol[1]."%'";
			}
		}else{
			$aramaDeger=str_replace("|","",$f);
			$aramaDigerKontrol=explode("=",$aramaDeger);
				if($aramaDigerKontrol[0]=="marka")
					$ozellikSorgu.=" and marka = '"._marka2($aramaDigerKontrol[1])."'";
				else if($aramaDigerKontrol[0]=="stok"){
					if($aramaDigerKontrol[1]=="yok")
						$ozellikSorgu.=" and stok = 0";
					else
						$ozellikSorgu.="";
				}
				else if($aramaDigerKontrol[0]=="fiyat"){
					$filtreFiyat=explode('-',$aramaDigerKontrol[1]);
					if(count($filtreFiyat)==2){
						if(round($filtreFiyat[0]) > 0 && round($filtreFiyat[1]) > 0){
							$ozellikSorgu.=" and satisFiyati >= ".round($filtreFiyat[0])." and satisFiyati <= ".round($filtreFiyat[1]);
							$minFiyat=round($filtreFiyat[0]);
							$maxFiyat=round($filtreFiyat[1]);
						}
						else if(round($filtreFiyat[0])==0){
							$ozellikSorgu.=" and satisFiyati <= ".round($filtreFiyat[1]);
							$maxFiyat=round($filtreFiyat[1]);
						}
						else if(round($filtreFiyat[1]) == 0){
							$ozellikSorgu.=" and satisFiyati >= ".round($filtreFiyat[0]);
							$minFiyat=round($filtreFiyat[0]);
						}
					}
					if(round($filtreFiyat[0]) > 0 || round($filtreFiyat[1]) > 0)
						$fiyatDugmeDurum= ' style="display:block;"';
				}
			else if($aramaDigerKontrol[0]=="yazar")
				$ozellikSorgu.=" and anahtarKelimeler = 1";
			else if($aramaDigerKontrol[0]=="kategori"){
				$katFiltreId=_kategoriId($aramaDigerKontrol[1]);
				if(!empty($katFiltreId))
					$kategoriFiltreIdleri[]=$katFiltreId;
			}
				else{
					$aramaDeger2=$aramaDigerKontrol[0].'=%'.$aramaDigerKontrol[1].'%';
					$ozellikSorgu=" and ozellikler like '%$aramaDeger2%'";
				}
			
		}
	}
	$seciliOzellikler=array();
	if(!empty($f) && preg_match_all('/\|([0-9]+)=([^|]+)\|/u',$f,$ozEsles,PREG_SET_ORDER)){
		foreach($ozEsles as $oz)
			$seciliOzellikler[$oz[1]]=$oz[2];
	}
	$kategoriFiltreIdleri=array_values(array_unique($kategoriFiltreIdleri));
	$kategoriFiltreGosterim=$kategoriFiltreIdleri;
	$filtreYazdirVeriKategori="";
	$filtreKategoriBaslik="Yaş Grupları";
	$filtreListeUstId=$id;

	if(!empty($kategoriFiltreIdleri)){
		$DBK="";
		foreach($kategoriFiltreIdleri as $kid){
			if($DBK==="")
				$DBK="kategori='".$kid."'";
			else
				$DBK.=" or kategori='".$kid."'";
		}
	}else if($tumKitaplar){
		$DBK="1=1";
	}else{
		$DBK="";
		$DBK.="kategori='".$id."'";
		_dbSorgu($DBKategoriler,"select * from kategoriler where durum='1' and ustKategori='".$id."' order by kategori");
		while($RsK=mysqli_fetch_assoc($DBKategoriler)){
			$DBK.=" or kategori='".$RsK['id']."'";
			_dbSorgu($DBKategoriler2,"select * from kategoriler where durum='1' and ustKategori='".$RsK['id']."'");
			while($RsK2=mysqli_fetch_assoc($DBKategoriler2)){
				$DBK.=" or kategori='".$RsK2['id']."'";
				_dbSorgu($DBKategoriler3,"select * from kategoriler where durum='1' and ustKategori='".$RsK2['id']."'");
				while($RsK3=mysqli_fetch_assoc($DBKategoriler3)){
					$DBK.=" or kategori='".$RsK3['id']."'";
				}
			}
		}
	}

	if($tumKitaplar){
		$filtreListeUstId=0;
		$filtreKategoriBaslik="Kategoriler";
	}
	_dbSorgu($DBAltVarMi,"select id from kategoriler where durum='1' and ustKategori='".$id."' limit 1");
	if(!$tumKitaplar && mysqli_num_rows($DBAltVarMi)==0 && $id!="en-yeniler"){
		_dbSorgu($DBMevcutKat,"select * from kategoriler where durum='1' and id='".$id."'");
		if(mysqli_num_rows($DBMevcutKat)!=0){
			$RsMevcutKat=mysqli_fetch_assoc($DBMevcutKat);
			if(!empty($RsMevcutKat['ustKategori']) && $RsMevcutKat['ustKategori']!='0'){
				$filtreListeUstId=$RsMevcutKat['ustKategori'];
			}
		}
	}

	_dbSorgu($DBKategorilerListe,"select * from kategoriler where durum='1' and ustKategori='".$filtreListeUstId."' order by kategori");
	while($RsK=mysqli_fetch_assoc($DBKategorilerListe)){
		_dbSorgu($DBKategorilerToplam1,"select id from urunler where durum='1'".$ozellikSorgu." and kategori='".$RsK['id']."'");
		$kategoriSay=mysqli_num_rows($DBKategorilerToplam1);
		$filtreYazdirVeriKategori.=kategoriFiltreListeSatiri($RsK, $kategoriSay, $kategoriFiltreGosterim);
	}
	$_SESSION['filtreKategoriler']=$filtreYazdirVeriKategori;

echo '<input type="hidden" name="filtreDeger" id="filtreDeger" value="'.$ozellikSorgu.'">';
	echo '<input type="hidden" name="deger" id="deger" value="'.$DBK.'">';
	
//	echo "select * from urunler where durum='1' and (".$DBK.")";
	_dbSorgu($DBToplam,"select * from urunler where durum='1' and (".$DBK.")".$ozellikSorgu."");
	$toplamKitap=mysqli_num_rows($DBToplam);
	if($toplamKitap==0){
		echo '<div class="urunYok">Ürün bulunamadı';
		if(!empty($f))
			echo '<br><a href="'.strtok($_SERVER['REQUEST_URI'],'?').'">Filtreleri temizle</a>';
		echo '</div>';
	}
	else{
	?>
	

    <div class="kitaplarımız">
        <div class="container">
        	<div class="row">
        		<div class="col filtreler">
				<div class="listeFiltre kitaplar-filtre-kutu">
		<div class="nc-filtre-ust">
			<span><i class="fas fa-sliders-h" aria-hidden="true"></i> Filtrele</span>
			<button type="button" class="filtreKapat" aria-label="Kapat"><i class="fas fa-times" aria-hidden="true"></i></button>
		</div>
		<div>
		<strong><?php echo $filtreKategoriBaslik;?></strong>
			<?php if(!empty($filtreYazdirVeriKategori))
			echo '<ul class="filtre-kategori-liste">'.$filtreYazdirVeriKategori.'</ul>';?>
		</div>

			<div>
		<strong>Fiyat Aralığı</strong>
		<ul>
				<li list="fiyat"><font>min<input type="text" name="filtreFiyatMin" id="filtreFiyatMin" value="<?php echo $minFiyat;?>" onkeypress="return sadeceSayi(event)"></font><font>max<input type="text" name="filtreFiyatMax" id="filtreFiyatMax" value="<?php echo $maxFiyat;?>" onkeypress="return sadeceSayi(event)"></font><button type="button" class="kitaplar-fiyat-filtre"<?php echo $fiyatDugmeDurum;?>>Filtrele</button></li>
		</ul>
		</div>
		<!--
		<div>
			<strong>Stok Durumu</strong>
			<ul>
				<li val="stok" deger="var"><i class="far fa-square"></i>Stokta Var</li>
				<li val="stok" deger="yok"><i class="far fa-square"></i>Stokta Yok</li>
			</ul>
		</div>
		-->	
		<?php
		_dbSorgu($DBKategori,"select * from kategoriler where durum='1' and id='".$id."'");
		$RsKategori=mysqli_fetch_assoc($DBKategori);
		$filtreler=explode(",",$RsKategori['ozellikler']);
		foreach($filtreler as $filtre){
			
				
			
			_dbSorgu($DBFiltre,"select * from ozellikler where filtre='1' and id='".$filtre."'");
			if(mysqli_num_rows($DBFiltre)!=0){
				$filtreYazdirVeri="";
				$filtreVeri="";
			$RsFiltre=mysqli_fetch_assoc($DBFiltre);
				$filtreVeri=$RsFiltre['deger'];


if($RsFiltre['cins']=="checkbox"){
	_dbSorgu($DBO,"select * from ozellik_deger where ozellik='".$filtre."' order by deger");
	while($RsO=mysqli_fetch_assoc($DBO)){
		_dbSorgu($DBFiltreToplam,"select * from urunler where durum='1'".$ozellikSorgu." and (".$DBK.") and ozellikler like '%[".$filtre.'=%'.$RsO['deger']."%]%'");
		if(mysqli_num_rows($DBFiltreToplam)!=0){
			$ozSecili=(isset($seciliOzellikler[$filtre]) && $seciliOzellikler[$filtre]===$RsO['deger']);
			$filtreYazdirVeri.='<li class="filtre-ozellik-item'.($ozSecili?' filtre-kategori-secili':'').'" val="'.htmlspecialchars($RsFiltre['ozellik'], ENT_QUOTES, 'UTF-8').'" deger="'.htmlspecialchars($RsO['deger'], ENT_QUOTES, 'UTF-8').'"><i class="'.($ozSecili?'fas fa-check-square':'far fa-square').'"></i>'.htmlspecialchars($RsO['deger'], ENT_QUOTES, 'UTF-8').' ('.mysqli_num_rows($DBFiltreToplam).')</li>';
		}

	}
}else{
	if(!empty($filtreVeri)){
		$filtreVeri=explode("|",$filtreVeri);
		foreach($filtreVeri as $filtreVeri2){
			_dbSorgu($DBFiltreToplam,"select * from urunler where durum='1'".$ozellikSorgu." and (".$DBK.") and ozellikler like '%[".$filtre.'=%'.$filtreVeri2."%]%'");
			if(mysqli_num_rows($DBFiltreToplam)!=0)
			$filtreYazdirVeri.='<li val="'.$RsFiltre['ozellik'].'" deger="'.$filtreVeri2.'"><i class="far fa-square"></i>'.$filtreVeri2.'  ('.mysqli_num_rows($DBFiltreToplam).')</li>';
		}
		
	}
}
				

				
				if(!empty($filtreYazdirVeri)){
					
				
			echo'
					<div>
		<strong>'.$RsFiltre['ozellik'].'</strong>
				<ul class="filtre-ozellik-liste">
				'.$filtreYazdirVeri.'
		
		</ul>
		</div>';
					}	
			
			}
		}
		$ss=1;
		if(isset($_GET['ss']))
			$ss=$_GET['ss'];
		?>
		


		

	</div>
				<div class="kitaplar-fil-dekor" aria-hidden="true">
					<img src="<?php echo $url;?>templates/images/fil.png?v=3" alt="">
				</div>
        		</div>
        		<div class="col kitaplar-icerik">
        			<div class="k-kitaplar">
					<div class="yazar-kitapları">
						<div class="yazarın-kitapları">
							<div class="kitaplar-liste-ust">
							<div class="kitaplar-liste-baslik">
							<div class="baslik kitaplar kitaplar-sayfa-baslik">
								<strong><i class="fas fa-book-open" aria-hidden="true"></i> Kitaplar</strong>
							</div>
							</div>
							<div class="listeUst">
	
	<button class="filtreleMobilDugme">Filtrele</button>
<select name="sirala" id="sirala" class="listeSirala">
<option value="1"<?php _selectSec('1',$ss,true);?>>Önerilen Sıralama</option>
<option value="2"<?php _selectSec('2',$ss,true);?>>Fiyata Göre Artan</option>
<option value="3"<?php _selectSec('3',$ss,true);?>>Fiyata Göre Azalan</option>
<option value="4"<?php _selectSec('4',$ss,true);?>>A dan Z ye</option>
<option value="5"<?php _selectSec('5',$ss,true);?>>Z den A ya</option>
<option value="6"<?php _selectSec('6',$ss,true);?>>Yeniden Eskiye</option>
<option value="7"<?php _selectSec('7',$ss,true);?>>Eskiden Yeniye</option>
</select>
	</div>
							</div>

							<?php $kampanyaMetni = kampanyaOranMetni(); if ($kampanyaMetni !== '') { ?>
							<div class="nc-kampanya-bant" role="note">
								<span class="nc-kampanya-bant__oran"><?php echo $kampanyaMetni; ?><small><?php echo _t('campaign_word'); ?></small></span>
								<span class="nc-kampanya-bant__metin">
									<strong><?php echo _t('campaign_title'); ?></strong>
									<span><?php echo _t('campaign_all_books'); ?></span>
								</span>
								<i class="fas fa-gift" aria-hidden="true"></i>
							</div>
							<?php } ?>

							<div class="kitaplar-grid">
							<?php
					
		//$SayfaSayisi=post('SayfaSayisi');
		$SayfaSonuc=32;
		if(isset($_GET['s']))
			$SayfaSayisi=$_GET['s'];
		else
			$SayfaSayisi=1;
		//$ss=4;
		$sirala='baslik';
		if($ss==1)
			$sirala='baslik';
		else if($ss==2)
			$sirala='satisFiyati';
		else if($ss==3)
			$sirala='satisFiyati desc';
		else if($ss==4)
			$sirala='baslik';
		else if($ss==5)
			$sirala='baslik desc';
		else if($ss==6)
			$sirala='id desc';
		else if($ss==7)
			$sirala='id';
		
		$SorguLimit=" LIMIT ".$SayfaSonuc*($SayfaSayisi-1).",".$SayfaSonuc;
			_dbSorgu($DB,"select ".urunListeAlanlari()." from urunler left join olculer on olculer.id=urunler.olculer where urunler.durum='1' and (".$DBK.")".$ozellikSorgu." order by ".$sirala.$SorguLimit);
			while($Rs=mysqli_fetch_assoc($DB)){
				$urunId=$Rs['id'];
			//_dbSorgu($DBGorsel,"select * from urun_resimler where urun='$urunId'");
			//	$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			// style="max-width:<?=round($Rs['yuzde']*1.2)
			?>
				<div class="row yazar-kitap">
								<div class="col">
									<div class="yazar-kitap-resim">
										<?php $kapakResim = htmlspecialchars(urunResim("",$Rs['id'],true,'default'), ENT_QUOTES, 'UTF-8'); ?>
										<div class="kitap-kapak-sarmal">
										<a href="<?php echo $url.$Rs['seoUrl'].'_'.$Rs['id'];?>.html" class="yazar-kitap-gorsel-link" title="<?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?>">
										<img src="<?php echo $kapakResim; ?>" alt="<?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?>">
										</a>
										<?php echo kitapYoutubeIkon($Rs['video']); ?>
										</div>
										<?php if ($kampanyaMetni !== '') { ?><span class="nc-kampanya-rozet" aria-hidden="true"><?php echo $kampanyaMetni; ?><small><?php echo _t('campaign_word'); ?></small></span><?php } ?>
									</div>
									<div class="yazar-kitap-aciklama">
										<b><a href="<?php echo $url;?><?php echo $Rs['seoUrl'].'_'.$Rs['id'];?>.html"><?php echo htmlspecialchars(urunBaslik($Rs), ENT_QUOTES, 'UTF-8'); ?></a></b>
										<?php if($Rs['satisFiyati']>0){ $kartFiyat = kitapFiyatlari($Rs); ?><span class="kitap-fiyat<?php if($kartFiyat['indirimli']) echo ' kitap-fiyat--indirimli'; ?>"><?php if($kartFiyat['indirimli']){ ?><del><?php echo number_format($kartFiyat['liste'],2,',','.');?>₺</del><?php } ?><?php echo number_format($kartFiyat['satis'],2,',','.');?>₺</span><?php } ?>
									</div>
								</div>
							</div>


			
<?php	}	?>
							</div>

							<div class="kitaplar-sayfalama">
			<?php
		$_fGet="";
		if($tumKitaplar)
			$RsKategori['seoUrl']="kitaplar";
		if($id=="en-yeniler"){
			if(isset($sayfaMarka))
				$RsKategori['seoUrl']=$seoUrl."-urunleri";
			else
				$RsKategori['seoUrl']="en-yeniler";
		}
			
		if(isset($_GET['f']))
			$_fGet="&f=".$_GET['f'];
			$toplamSayfa=ceil(mysqli_num_rows($DBToplam)/32);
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
				$iUrl=$url.$RsKategori['seoUrl'].'/?s='.($i+1).$ssSayfa.$_fGet;
				if($SayfaSayisi==($i+1)){
					$listSelected=" class=\"listSelected\"";
					$iUrl='#';
				}
					
			echo'<li'.$listSelected.'><a href="'.$iUrl.'">'.($i+1).'</a></li>';	
			}
				
				if($SayfaSayisi<$toplamSayfa){
					$oncekiSayfa=$url.$RsKategori['seoUrl'].'/?s='.($SayfaSayisi+1).$_fGet;
				}
				else
					$oncekiSayfa="#";
				
		echo '		<li><a href="'.$oncekiSayfa.'">Sonraki ></a></li>
		</ul>';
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
	<?php
	}?>
</div>

<script type="text/javascript">
//	window.onload = function () {

  //};
</script>