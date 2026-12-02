<?php
//Ürün Sayfası
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
get('seoUrl');
$idSorgu="";
if(isset($_GET['id'])){
	get('id');
	$idSorgu=" and id='".$id."'";
}
	

_dbSorgu($Db,"select * from urunler where durum='1' and seoUrl='".$seoUrl."'".$idSorgu);

if(mysqli_num_rows($Db)==0){
	echo '<div class="icerikDis"><div class="urunYok">' . htmlspecialchars(_t('product_not_found'), ENT_QUOTES, 'UTF-8') . '</div></div>';
}else{
$Rs=mysqli_fetch_assoc($Db);
$baslik= urunBaslik($Rs);
// Fiyatlar (kampanya oranı varsa liste fiyatından düşülmüş hali): config/fonksiyon.php kitapFiyatlari()
$fiyatlar=kitapFiyatlari($Rs);
$listeFiyatHam=$fiyatlar['liste'];
$satisHam=$fiyatlar['satis'];
$indirimliGosterim=$fiyatlar['indirimli'];
$indirim=$indirimliGosterim ? (int)round(100 - ($satisHam / $listeFiyatHam * 100)) : 0;
$fiyat=number_format($listeFiyatHam, 2, ',', '.');
$satisFiyati=number_format($satisHam, 2, ',', '.');
$marka=$Rs['marka'];
$aciklama= urunAciklamaIcerik($Rs);
//$ozellikler=$Rs['ozellikler'];
//$=$Rs[''];
//$=$Rs[''];


if(!empty($Rs['yazarlar'])){


$yazarBol=explode(",",$Rs['yazarlar']);
$yazarEk="";
if(count($yazarBol)>3)
$yazarEk= dilEnMi() ? 's' : 'lar';
foreach($yazarBol as $yazarBolX){
	if(!empty($yazarBolX)){
		if(empty($yazarYeni))
			$yazarYeni=" and (id='".$yazarBolX."'";
		else
	        $yazarYeni.=" or id='".$yazarBolX."'";
	}
}
if(!empty($yazarYeni))
$yazarYeni.=")";
_dbSorgu($DBY,"Select * from yazarlar where durum!=0".$yazarYeni." order by isim");
while($RsY=mysqli_fetch_assoc($DBY))
    $yazarlar.='<a href="'.$url.'yazar/'.$RsY['seo'].'/" >'.$RsY['isim'].'</a>';
}


if(!empty($Rs['cizerler'])){

	$cizerBol=explode(",",$Rs['cizerler']);


	$cizerEk="";
	if(count($cizerBol)>3)
	$cizerEk= dilEnMi() ? 's' : 'ler';
	foreach($cizerBol as $cizerBolX){
		if(!empty($cizerBolX)){
			if(empty($cizerYeni))
				$cizerYeni=" and (id='".$cizerBolX."'";
			else
				$cizerYeni.=" or id='".$cizerBolX."'";
		}
	}
	if(!empty($cizerYeni))
	$cizerYeni.=")";
	_dbSorgu($DBY,"Select * from yazarlar where durum!=0".$cizerYeni." order by isim");
	while($RsY=mysqli_fetch_assoc($DBY))
		$cizerler.='<a href="'.$url.'yazar/'.$RsY['seo'].'/" >'.$RsY['isim'].'</a>';
	}


	$favoriDurum="false";
	if(isset($_SESSION[$SessionEk.'session_id'])){
		_dbSorgu($DbFavori,"select * from favoriler where musteriId='".$_SESSION[$SessionEk.'kullanici_Id']."' and urunId='".$Rs['id']."'");
		if(mysqli_num_rows($DbFavori)!=0)
			$favoriDurum="true";
	}
	
	_dbSorgu($DbResim,"select * from urun_resimler where durum='1' and urun='".$Rs['id']."' order by sira");
	while($RsResim=mysqli_fetch_assoc($DbResim)){
		if(empty($ResimUrl))
		$ResimUrl=$url.'images/mega/'.$RsResim['resim'].'.jpg';
		$ResimUrlMini=$url.'images/mini/'.$RsResim['resim'].'.jpg';
		$Resimler.='<img src="'.$url.'images/mega/'.$RsResim['resim'].'.jpg" alt="" loading="lazy"'.(empty($Resimler)?' class="is-secili"':'').'>';
	}
	

	function ncUrunBilgi($ikon, $etiket, $deger){
		$ikonHtml = $ikon !== '' ? '<i class="fas '.$ikon.'" aria-hidden="true"></i>' : '';
		return '<li><span>'.$ikonHtml.$etiket.'</span><span>'.$deger.'</span></li>';
	}
	function ncOzellikIkon($ad){
		$eslesmeler = array(
			'/tema|konu/iu' => 'fa-tags',
			'/sayfa/iu' => 'fa-file-alt',
			'/(ebat|boyut)/iu' => 'fa-ruler-combined',
			'/cilt/iu' => 'fa-book',
			'/(dil)/iu' => 'fa-language',
			'/(tarih|bask|basım)/iu' => 'fa-calendar-alt',
			'/(çevir|cevir)/iu' => 'fa-exchange-alt',
		);
		foreach ($eslesmeler as $desen => $ikon)
			if (preg_match($desen, $ad)) return $ikon;
		return 'fa-bookmark';
	}

	$temaEtiketleri=array();
	$Ozellikler=explode("]",$Rs['ozellikler']);
	foreach($Ozellikler as $ozellik){
		if(!empty($ozellik)){
			$ozellik=str_replace("[","",$ozellik);
			$ozellikBol=explode("=",$ozellik);
			_dbSorgu($DbOzellik,"select * from ozellikler where id='".$ozellikBol[0]."'");
			$RsOzellik=mysqli_fetch_assoc($DbOzellik);
			if($ozellikBol[0]!="17"){
				$ozellikx.= ncUrunBilgi(ncOzellikIkon($RsOzellik['ozellik']), htmlspecialchars(ozellikEtiket($RsOzellik['ozellik']), ENT_QUOTES, 'UTF-8'), preg_replace('/\s*,\s*/', ', ', $ozellikBol[1]));
				if(preg_match('/tema/iu',$RsOzellik['ozellik']))
					foreach(explode(',',$ozellikBol[1]) as $t)
						if(trim($t)!=='') $temaEtiketleri[]=trim($t);
			}
		}
	}
$sesliKitap=_t('no');
if($Rs['sesliKitap']==1)
$sesliKitap=_t('yes');

$kategoriAdi='';
$kategoriSeo='';
if(!empty($Rs['kategori'])){
	_dbSorgu($DbUrunKat,"select kategori,seoUrl from kategoriler where id='".(int)$Rs['kategori']."'");
	if($RsUrunKat=mysqli_fetch_assoc($DbUrunKat)){
		$kategoriAdi=$RsUrunKat['kategori'];
		$kategoriSeo=$RsUrunKat['seoUrl'];
	}
}
$satisVar=!($Rs['yakinda']==1 || round((float)$Rs['satisFiyati'])==0);
$disLink=trim((string)$Rs['disLink']);
$disHedef=($disLink!=='' && $disLink!=='#') ? ' target="_blank" rel="noopener"' : '';
$resimSayisi=mysqli_num_rows($DbResim);
?>

<div class="gorselBuyuk">
<div><i class="kapat fas fa-times"></i></div>
<i class="fa fa-chevron-left" aria-hidden="true" id="gorselBuyukGeri"></i>
<i class="fa fa-chevron-right" aria-hidden="true" id="gorselBuyukIleri"></i>
<div class="gorsel" style="background-image:url('<?=$ResimUrl;?>');"></div>

</div>
<div class="kitap-detay nc-urun">
	<div class="nc-urun__susler" aria-hidden="true">
		<img class="nc-sus nc-sus--balon-sol" src="<?=$url;?>templates/images/tema/balon.png" alt="">
		<img class="nc-sus nc-sus--cocuk" src="<?=$url;?>templates/images/tema/cocuk-kedi.png" alt="">
		<img class="nc-sus nc-sus--fil-gozluk" src="<?=$url;?>templates/images/tema/kategori/kat-fil.png" alt="">
		<img class="nc-sus nc-sus--kelebek-sag" src="<?=$url;?>templates/images/tema/kelebek.png" alt="">
		<img class="nc-sus nc-sus--kiz" src="<?=$url;?>templates/images/tema/kiz-fil.png" alt="">
		<img class="nc-sus nc-sus--tavsan" src="<?=$url;?>templates/images/tema/kategori/kat-tavsan.png" alt="">
	</div>

	<div class="nc-urun__kap">
		<nav class="nc-urun__yol" aria-label="breadcrumb">
			<a href="<?=$url;?>"><i class="fas fa-home" aria-hidden="true"></i> <?php echo _t('menu_home'); ?></a>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<a href="<?=$url;?>kitaplar/"><?php echo _t('menu_books'); ?></a>
			<?php if($kategoriAdi!=='' && $kategoriSeo!==''){ ?>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<a href="<?=$url.htmlspecialchars($kategoriSeo, ENT_QUOTES, 'UTF-8');?>/"><?=htmlspecialchars($kategoriAdi, ENT_QUOTES, 'UTF-8');?></a>
			<?php } ?>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
			<span><?=$baslik;?></span>
		</nav>

		<div class="kitap-icerik nc-urun__ust">
			<div class="nc-urun__galeri">
				<div class="kitap-resmi nc-urun__kapak">
					<img src="<?=$ResimUrl;?>" alt="<?=htmlspecialchars($baslik, ENT_QUOTES, 'UTF-8');?>">
					<span class="nc-urun__buyut" aria-hidden="true"><i class="fas fa-search-plus"></i></span>
				</div>
			</div>

			<div class="nc-urun__bilgi">
				<?php if($kategoriAdi!==''){ ?>
				<span class="nc-urun__rozet"><?=htmlspecialchars($kategoriAdi, ENT_QUOTES, 'UTF-8');?></span>
				<?php } ?>
				<h1 class="nc-urun__baslik"><?=$baslik;?></h1>

				<?php if(!empty($yazarlar) || !empty($cizerler)){ ?>
				<div class="nc-urun__kisiler">
					<?php if(!empty($yazarlar)){ ?>
					<span><?php echo _t('product_author'); ?><?=$yazarEk?>: <?=$yazarlar;?></span>
					<?php } if(!empty($cizerler)){ ?>
					<span><?php echo _t('product_illustrator'); ?><?=$cizerEk?>: <?=$cizerler;?></span>
					<?php } ?>
				</div>
				<?php } ?>

				<?php $kampanyaMetni = kampanyaOranMetni(); ?>
				<div class="kitap-fiyat nc-urun__satin<?php if($indirimliGosterim || $kampanyaMetni!=='') echo ' nc-urun__satin--indirimli'; ?>">
					<?php if($kampanyaMetni!==''){ ?>
					<p class="nc-urun__indirim-rozet nc-urun__indirim-rozet--kampanya" role="note"><i class="fas fa-gift" aria-hidden="true"></i><span><?php echo $kampanyaMetni; ?></span> <?php echo _t('campaign_title'); ?></p>
					<?php } elseif($indirimliGosterim){ ?>
					<p class="nc-urun__indirim-rozet" role="note"><span>%<?php echo $indirim; ?></span> indirim</p>
					<?php } ?>
					<?php if(round((float)$Rs['satisFiyati'])>0){ ?>
					<div class="urunFiyatBilgileri">
						<div class="urunFiyat">
							<?php if($indirimliGosterim && $listeFiyatHam>$satisHam){ ?>
							<font class="ilkFiyat nc-urun__liste-fiyat"><?php echo fiyatBol($fiyat);?></font>
							<?php } ?>
							<font class="fiyat"><?php echo fiyatBol($satisFiyati);?></font>
						</div>
					</div>
					<?php } ?>
					<a class="urunSepeteEkle<?php if(!$satisVar) echo ' urunSepeteEkle--yakinda';?>" id="sepeteEkleXX" href="<?=htmlspecialchars($disLink!=='' ? $disLink : '#', ENT_QUOTES, 'UTF-8');?>"<?=$disHedef;?>>
						<?php if($satisVar){ ?><i class="fas fa-shopping-cart" aria-hidden="true"></i> <font><?php echo _t('product_buy'); ?></font><?php } else { ?><i class="fas fa-hourglass-half" aria-hidden="true"></i> <font><?php echo _t('product_soon'); ?></font><?php } ?>
					</a>
				</div>

				<div class="kitap-özellikleri nc-urun__ozellikler">
					<ul class="kitapBilgiler">
						<?php
						echo ncUrunBilgi('fa-barcode', _t('product_barcode'), htmlspecialchars((string)$Rs['barkod'], ENT_QUOTES, 'UTF-8'));
						if($kategoriAdi!=='')
							echo ncUrunBilgi('fa-child', _t('product_age'), htmlspecialchars($kategoriAdi, ENT_QUOTES, 'UTF-8'));
						echo $ozellikx;
						echo ncUrunBilgi('fa-headphones', _t('product_audiobook'), $sesliKitap);
						?>
					</ul>
				</div>
			</div>

			<?php
			// Alt sıra: kitabın içinden görseller + kitabın videosu
			$galeriVar=$resimSayisi>=2;
			$videoAdres=trim((string)$Rs['video']);
			$videoVar=$videoAdres!=='';
			$videoId=youtubeId($videoAdres);
			if($galeriVar || $videoVar){
			?>
			<div class="nc-urun__alt<?php if(!($galeriVar && $videoVar)) echo ' nc-urun__alt--tek'; ?>">
				<?php if($galeriVar){ ?>
				<div class="kitap-tanitim nc-urun__kucukler">
					<h2 class="nc-urun__bolum-baslik"><i class="fas fa-images" aria-hidden="true"></i><?php echo _t('product_from_book'); ?></h2>
					<div class="tadımlık-görüntüler">
						<?=$Resimler;?>
					</div>
				</div>
				<?php } ?>
				<?php if($videoVar){ ?>
				<div class="nc-urun__video">
					<h2 class="nc-urun__bolum-baslik nc-urun__bolum-baslik--video"><i class="fab fa-youtube" aria-hidden="true"></i><?php echo _t('product_video'); ?></h2>
					<a class="nc-urun__video-kart<?php if($videoId==='') echo ' nc-urun__video-kart--gorselsiz'; ?>" href="<?=htmlspecialchars($videoAdres, ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer"<?php if($videoId!=='') echo ' style="background-image:url(\'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg\');"'; ?>>
						<span class="nc-urun__video-oynat" aria-hidden="true"><i class="fas fa-play"></i></span>
						<span class="nc-urun__video-etiket"><i class="fab fa-youtube" aria-hidden="true"></i><?php echo _t('product_watch_yt'); ?></span>
					</a>
				</div>
				<?php } ?>
			</div>
			<?php } ?>
		</div>

		<section class="nc-urun__hakkinda">
			<div class="kitap-aciklamasi">
				<div class="row">
					<div class="col aciklama"><h2 class="nc-urun__bolum-baslik nc-urun__bolum-baslik--hakkinda"><i class="fas fa-book-open" aria-hidden="true"></i><?php echo _t('product_description'); ?></h2></div>
					<div class="col dugmeKitaptan" style="display:none;">
						<div><?php echo _t('product_from_book'); ?></div>
					</div>
				</div>
			</div>
			<div class="kitap-açıklama">
				<?=$aciklama?>
			</div>
			<?php if(!empty($Rs['kitaptan'])){ ?>
			<div class="kitaptan" style="display:none;">
				<iframe src="https://docs.google.com/viewer?url=<?=$url?>/pdf/kitaptan/<?=$Rs['id']?>.pdf&amp;embedded=true" frameborder="0"></iframe>
			</div>
			<?php } ?>
		</section>

		<?php
		$yazarlar=explode(",",$Rs['yazarlar']);
		foreach($yazarlar as $yazar){
			if(!empty($yazar)){
				if(empty($yazarSorgu))
				$yazarSorgu="yazarlar LIKE '%,".$yazar.",%'";
				else
				$yazarSorgu.="or yazarlar LIKE '%,".$yazar.",%'";
			}
		}
		kategoriler($Rs['kategori']);
		if(empty($anaSayfaKategoriler))
		$anaSayfaKategoriler="kategori='".$Rs['kategori']."'";
		else
		$anaSayfaKategoriler.="or kategori='".$Rs['kategori']."'";

		if(!empty($yazarSorgu))
		$yazarSorgu=" and (".$yazarSorgu.") ";
		if(empty($Rs['bag']))
		_dbSorgu($DbR,"select * from urunler where id!='".$Rs['id']."' and durum='1' and yakinda!='1'".$yazarSorgu."order by rand() LIMIT 4");
		else{
			$bagUrunler=explode(',',$Rs['bag']);
			foreach($bagUrunler as $bagUrun){
				if(empty($bagUrunlerSorgu))
				$bagUrunlerSorgu="id='".$bagUrun."'";
				else
				$bagUrunlerSorgu.=" or id='".$bagUrun."'";
			}
			_dbSorgu($DbR,"select * from urunler where ".$bagUrunlerSorgu);
		}
		$benzerKitaplar=array();
		while($RsR=mysqli_fetch_assoc($DbR))
			$benzerKitaplar[]=$RsR;
		if(count($benzerKitaplar)<4){
			if(!empty($anaSayfaKategoriler))
			$anaSayfaKategoriler=" and (".$anaSayfaKategoriler.") ";
			_dbSorgu($DbR,"select * from urunler where id!='".$Rs['id']."' and durum='1' and yakinda!='1'".$anaSayfaKategoriler."order by rand() LIMIT ".(4-count($benzerKitaplar)));
			while($RsR=mysqli_fetch_assoc($DbR))
				$benzerKitaplar[]=$RsR;
		}
		if(!empty($benzerKitaplar)){
		?>
		<section class="nc-urun__benzer">
			<div class="nc-baslik nc-baslik--orta">
				<h2><span class="nc-yaprak" aria-hidden="true"></span><span class="nc-renkli"><?php echo _t('product_similar'); ?></span><span class="nc-yaprak nc-yaprak--ters" aria-hidden="true"></span></h2>
			</div>
			<div class="nc-urun__benzer-liste">
			<?php foreach($benzerKitaplar as $RsR){
				$benzerKitapUrl = $url.$RsR['seoUrl'].'_'.$RsR['id'].'.html';
				$benzerBaslik = htmlspecialchars(urunBaslik($RsR), ENT_QUOTES, 'UTF-8');
				$kapakResim = htmlspecialchars(urunResim($RsR['seoUrl'],$RsR['id'],true), ENT_QUOTES, 'UTF-8');
			?>
				<div class="row yazar-kitap">
					<div class="col">
						<div class="yazar-kitap-resim">
							<div class="kitap-kapak-sarmal">
								<a href="<?php echo $benzerKitapUrl; ?>" class="yazar-kitap-gorsel-link" title="<?php echo $benzerBaslik; ?>">
									<img src="<?php echo $kapakResim; ?>" alt="<?php echo $benzerBaslik; ?>">
								</a>
								<?php echo kitapYoutubeIkon($RsR['video']); ?>
							</div>
						</div>
						<div class="yazar-kitap-aciklama">
							<b><a href="<?php echo $benzerKitapUrl; ?>"><?php echo $benzerBaslik; ?></a></b>
						</div>
					</div>
				</div>
			<?php } ?>
			</div>
		</section>
		<?php } ?>
	</div>
</div>


	<?php
}?>
	<script type="text/javascript">
	var urunId="<?php echo $seoUrl;?>";
	$("#sepeteEkle, #sepeteEkleMobil").click(function(){
		
		sepeteEkle(urunId);
	//var data = new FormData();

		//data.append("id", urunId);
		//data.append("miktar",  $( '#miktar' ).val());
		
	
	
	//Islem("?islem=sepeteEkle",data,".sepetNum","",sepetGuncelle);
	
	//var sepeteEkle =parseInt($(".ustSepet").attr("toplam"));
	
	
	//sepetToplam+=parseInt($("#sepetMiktar").val());
	
	//$(".ustSepet").attr("toplam",sepetToplam);
	
	//$(".ustSepet > font").html(sepetToplam);
})

$(".dugmeKitaptan").click(function(){
	$(".kitaptan").show();
	$(".kitap-açıklama").hide();
	
})
$(".aciklama").click(function(){
	$(".kitaptan").hide();
	$(".kitap-açıklama").show();
	
})
		var yorumYap=false;
		var PuanVerSecili=0;
		var PuanVerBilgi= ["Çok Kötü","Kötü","Ne İyi ve Kötü","İyi","Çok İyi"];

		$(".urunPuanVer i").addClass("urunPuanVerSeciliDegil");
		$(".urunPuanVer i").hover(function(){
			$(".urunPuanVerAciklama").html(PuanVerBilgi[$(this).index()]);
			for(var i=0; i<$(".urunPuanVer i").length; i++){
				if(i<$(this).index()+1){
					$(".urunPuanVer i").eq(i).removeClass("urunPuanVerSeciliDegil");
					$(".urunPuanVer i").eq(i).addClass("urunPuanVerSecili");	
				}else{
					$(".urunPuanVer i").eq(i).removeClass("urunPuanVerSecili");
					$(".urunPuanVer i").eq(i).addClass("urunPuanVerSeciliDegil");		
				}
				
			}
			
		},function(){

		})
		$(".urunPuanVer").hover(function(){
			
		},function(){
			
			if(PuanVerSecili==0){
				$(".urunPuanVerAciklama").html("");
				$(".urunPuanVer i").removeClass("urunPuanVerSecili");
				$(".urunPuanVer i").addClass("urunPuanVerSeciliDegil");	
			}else{
				$(".urunPuanVerAciklama").html(PuanVerBilgi[PuanVerSecili-1]);
				for(var i=0; i<$(".urunPuanVer i").length; i++){
					if(i<PuanVerSecili){
						$(".urunPuanVer i").eq(i).removeClass("urunPuanVerSeciliDegil");
						$(".urunPuanVer i").eq(i).addClass("urunPuanVerSecili");		
					}else{
						$(".urunPuanVer i").eq(i).removeClass("urunPuanVerSecili");
						$(".urunPuanVer i").eq(i).addClass("urunPuanVerSeciliDegil");			
					}
					
				}
			}
			
		})
		$(".urunPuanVer i").click(function(){
			PuanVerSecili=$(this).index();
			PuanVerSecili++;
		})
		
		$(".yorumYapDugme button").click(function(){
		
			if(yorumYap==false){
				$(".yorumYapDugme").animate({marginTop:"6px"});
				$(".urunYorumYap").animate({height:"270px"},1000,function(){
					$(".urunYorumYap").animate({opacity:"1"},function(){
				
					});
					$(".yorumYapDugme button").html("Yorumu Gönder");
					
				});	
			yorumYap=true;
			}else{
					var data = new FormData();
					data.append("id", urunId);
					data.append("yorum",  $( '#yorum' ).val());
					data.append("baslik",  $( '#baslik' ).val());
					data.append("puan",  PuanVerSecili);
				Islem("?islem=yorumYap",data,"","",yorumYapildi);
			}
			
		});
		function yorumYapildi(){
			$(".urunYorumYap").slideUp();
			$(".yorumYapDugme").slideUp();
		}
		var urunGorselDefault=0;
		$(".urunGorseller ul li").click(function(){
			urunGorselDefault=$(this).index();
			$(".urunGorseller div:nth-child(1)").css("background-image","url("+$(this).attr("gorsel")+")");
			$(".urunGorseller ul li").css("opacity","0.5");
			$(this).css("opacity","1");
			
		})
		$(".urunGorseller >div:last-child > i:last-child").click(function(){
			if((urunGorselDefault+1)==$(".urunGorseller ul li").length || urunGorselDefault>$(".urunGorseller ul li").length)
			return false;
			else{
				urunGorselDefault++;
				$(".urunGorseller div:nth-child(1)").css("background-image","url("+$(".urunGorseller ul li").eq(urunGorselDefault).attr("gorsel")+")");
				$(".urunGorseller ul li").css("opacity","0.5");
				$(".urunGorseller ul li").eq(urunGorselDefault).css("opacity","1");
				if(urunGorselDefault>3)
				$(".urunGorseller >div:last-child ul").css("margin-top",-((urunGorselDefault-3)*83)+"px");
			}
		})
		$(".urunGorseller >div:last-child > i:first-child").click(function(){
			if(urunGorselDefault==0 || urunGorselDefault<0)
			return false;
			else{
				urunGorselDefault--;
				$(".urunGorseller div:nth-child(1)").css("background-image","url("+$(".urunGorseller ul li").eq(urunGorselDefault).attr("gorsel")+")");
				$(".urunGorseller ul li").css("opacity","0.5");
				$(".urunGorseller ul li").eq(urunGorselDefault).css("opacity","1");
				if(urunGorselDefault<($(".urunGorseller ul li").length-4))
				$(".urunGorseller >div:last-child ul").css("margin-top",-((urunGorselDefault)*83)+"px");
			}
		})
		$(".urunGorseller ul li").hover(function(){
			$(".urunGorseller ul li").css("opacity","0.5");
			$(this).css("opacity","1");
			$(".urunGorseller ul li").eq(urunGorselDefault).css("opacity","1");
		},function(){
			$(".urunGorseller ul li").css("opacity","0.5");
			$(".urunGorseller ul li").eq(urunGorselDefault).css("opacity","1");
		})
					function urunDetayGit(Deger,scrollDurum=true){
				$(".urunIcerik > div").hide();
				$(".urunIcerik > div").eq(Deger).show();
				$(".urunDetayTab div").removeClass("urunDetayTabSecili");
				$(".urunDetayTab > div").eq(Deger).addClass("urunDetayTabSecili");
						if(scrollDurum==true){
				var scrollKonum=$('.urunDetayTab').offset().top-20;
				$("html, body").animate({scrollTop: scrollKonum}, 700);			
						}
				
			}
		<?php if (empty($aciklama))
		echo 'urunDetayGit(1,false);';
		?>
		$(".sepeteEkleMobil .miktar select").change(function(){
			$("#miktar").val($(this).val())
		})
		$(".urunBaslikMobil > .urunBaslik").html($(".urunBaslik").html());
		$(".gorselBuyuk .kapat").click(function(){
			$(".gorselBuyuk").fadeOut();
		})
		$(".kitap-resmi img").click(function(){
			$(".gorselBuyuk").fadeIn();
		})
		
		$(".tadımlık-görüntüler img").click(function(){
			simdikiGorsel=$(this).index();
			$(".kitap-resmi img").attr("src",$(this).attr("src"));
			$(".gorselBuyuk .gorsel").css("background-image","url("+$(this).attr("src")+")");
			$(".tadımlık-görüntüler img").removeClass("is-secili");
			$(this).addClass("is-secili");
		})
		var simdikiGorsel=0;
		$("#gorselBuyukIleri").click(function(){
			if(simdikiGorsel<$(".tadımlık-görüntüler img").length-1)
			simdikiGorsel++;
			else
			simdikiGorsel=0;
			$(".tadımlık-görüntüler img").eq(simdikiGorsel).trigger("click");
		})
		$("#gorselBuyukGeri").click(function(){
			if(simdikiGorsel==0)
			simdikiGorsel=$(".tadımlık-görüntüler img").length-1;
			else
			simdikiGorsel--;
			$(".tadımlık-görüntüler img").eq(simdikiGorsel).trigger("click");
		})
	</script>