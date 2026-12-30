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
$ncUrunId=(int)$Rs['id'];
$ncOzelArka=in_array($ncUrunId, array(472,471,470,469,468,467,464,460,459,458,457,456,454,446,445,444,443,442,436,434,373,364,363,312,301,299,283,278,248,246,222,211,210,209,208,207,205,204,198,196,194,183,179,296,297,289,321,293,343,360,329,354,356,450,355,347,348,379,371,349,244,200,170,201,172,166,157,330), true);
$ncGaleriArkaKapali=in_array($ncUrunId, array(156,155,154,151,171,167,148,158,169,149,150,264,263,265,338,237,161,274,276,199,239,164,339,310,202,295,168,165,192), true);
$ncGaleriArka=(!$ncOzelArka && !$ncGaleriArkaKapali && $resimSayisi>=2 && file_exists('templates/images/tema/kitap/galeri/'.$ncUrunId.'.png'));
?>

<div class="gorselBuyuk">
<div><i class="kapat fas fa-times"></i></div>
<i class="fa fa-chevron-left" aria-hidden="true" id="gorselBuyukGeri"></i>
<i class="fa fa-chevron-right" aria-hidden="true" id="gorselBuyukIleri"></i>
<div class="gorsel" style="background-image:url('<?=$ResimUrl;?>');"></div>

</div>
<div class="kitap-detay nc-urun<?php if((int)$Rs['id']===472) echo ' nc-urun--homini'; if((int)$Rs['id']===471) echo ' nc-urun--ziyaret'; if((int)$Rs['id']===470) echo ' nc-urun--defolu'; if((int)$Rs['id']===469) echo ' nc-urun--kedi'; if((int)$Rs['id']===468) echo ' nc-urun--cicek'; if((int)$Rs['id']===467) echo ' nc-urun--mektup'; if((int)$Rs['id']===464) echo ' nc-urun--panayir'; if((int)$Rs['id']===456) echo ' nc-urun--lizzy'; if((int)$Rs['id']===454) echo ' nc-urun--pera'; if((int)$Rs['id']===436) echo ' nc-urun--neler'; if((int)$Rs['id']===434) echo ' nc-urun--ogun'; if((int)$Rs['id']===373) echo ' nc-urun--okyanus'; if((int)$Rs['id']===364) echo ' nc-urun--gunes'; if((int)$Rs['id']===296) echo ' nc-urun--ahsap'; if((int)$Rs['id']===297) echo ' nc-urun--su'; if((int)$Rs['id']===289) echo ' nc-urun--maksi'; if((int)$Rs['id']===321) echo ' nc-urun--ringo'; if((int)$Rs['id']===293) echo ' nc-urun--toprak'; if((int)$Rs['id']===343) echo ' nc-urun--gece'; if((int)$Rs['id']===360) echo ' nc-urun--gokyuzu'; if((int)$Rs['id']===329) echo ' nc-urun--duyu'; if((int)$Rs['id']===354) echo ' nc-urun--ilkkar'; if((int)$Rs['id']===356) echo ' nc-urun--aramak'; if((int)$Rs['id']===450) echo ' nc-urun--gulme'; if((int)$Rs['id']===355) echo ' nc-urun--sengelmeden'; if((int)$Rs['id']===347) echo ' nc-urun--agac'; if((int)$Rs['id']===348) echo ' nc-urun--fare'; if((int)$Rs['id']===379) echo ' nc-urun--ejderha'; if((int)$Rs['id']===371) echo ' nc-urun--renk'; if((int)$Rs['id']===349) echo ' nc-urun--cocuknedir'; if((int)$Rs['id']===363) echo ' nc-urun--zaman'; if((int)$Rs['id']===301) echo ' nc-urun--bukalemun'; if((int)$Rs['id']===194) echo ' nc-urun--yaris'; if((int)$Rs['id']===179) echo ' nc-urun--ispinoz'; if((int)$Rs['id']===460) echo ' nc-urun--sesimiz'; if((int)$Rs['id']===446) echo ' nc-urun--emzik'; if((int)$Rs['id']===443) echo ' nc-urun--disler'; if((int)$Rs['id']===457) echo ' nc-urun--kelime'; if((int)$Rs['id']===459) echo ' nc-urun--mikrop'; if((int)$Rs['id']===458) echo ' nc-urun--eller'; if((int)$Rs['id']===444) echo ' nc-urun--sakinlesme'; if((int)$Rs['id']===445) echo ' nc-urun--bezler'; if((int)$Rs['id']===442) echo ' nc-urun--ayaklar'; if((int)$Rs['id']===244) echo ' nc-urun--sihirli'; if((int)$Rs['id']===200) echo ' nc-urun--kurtar'; if((int)$Rs['id']===299) echo ' nc-urun--doga'; if((int)$Rs['id']===207) echo ' nc-urun--sayilar'; if((int)$Rs['id']===278) echo ' nc-urun--orman'; if((int)$Rs['id']===222) echo ' nc-urun--kirpik'; if((int)$Rs['id']===183) echo ' nc-urun--hippo'; if((int)$Rs['id']===248) echo ' nc-urun--olcu'; if((int)$Rs['id']===209) echo ' nc-urun--zach'; if((int)$Rs['id']===208) echo ' nc-urun--ozur'; if((int)$Rs['id']===210) echo ' nc-urun--azimli'; if((int)$Rs['id']===283) echo ' nc-urun--deniz'; if((int)$Rs['id']===312) echo ' nc-urun--ay'; if((int)$Rs['id']===246) echo ' nc-urun--wrong'; if((int)$Rs['id']===211) echo ' nc-urun--unicorn'; if((int)$Rs['id']===205) echo ' nc-urun--kulak'; if((int)$Rs['id']===198) echo ' nc-urun--dot'; if((int)$Rs['id']===196) echo ' nc-urun--yavru'; if((int)$Rs['id']===204) echo ' nc-urun--anlas'; if((int)$Rs['id']===170) echo ' nc-urun--marangoz'; if((int)$Rs['id']===201) echo ' nc-urun--ayseven'; if((int)$Rs['id']===172) echo ' nc-urun--pastaci'; if((int)$Rs['id']===166) echo ' nc-urun--bahse'; if((int)$Rs['id']===157) echo ' nc-urun--gordugunde'; if((int)$Rs['id']===330) echo ' nc-urun--balina'; if($ncGaleriArka) echo ' nc-urun--galeri'; ?>">
	<?php if((int)$Rs['id']===472){ ?>
	<div class="nc-homini-arka" aria-hidden="true">
		<img class="nc-homini-arka__tekne" src="<?=$url;?>templates/images/tema/kitap/kaptan-homini-tekne.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===471){ ?>
	<div class="nc-ziyaret-arka" aria-hidden="true">
		<img class="nc-ziyaret-arka__orman" src="<?=$url;?>templates/images/tema/kitap/ziyaret-tilki.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===470){ ?>
	<div class="nc-defolu-arka" aria-hidden="true">
		<img class="nc-defolu-arka__ev" src="<?=$url;?>templates/images/tema/kitap/defolu-besli-arka.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===469){ ?>
	<div class="nc-kedi-arka" aria-hidden="true">
		<img class="nc-kedi-arka__kosu" src="<?=$url;?>templates/images/tema/kitap/pantolonlu-kedi-kosu.png" alt="">
		<img class="nc-kedi-arka__uyku" src="<?=$url;?>templates/images/tema/kitap/pantolonlu-kedi-uyku.png" alt="">
		<img class="nc-kedi-arka__dusme" src="<?=$url;?>templates/images/tema/kitap/pantolonlu-kedi-dusme.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===468){ ?>
	<div class="nc-cicek-arka" aria-hidden="true">
		<img class="nc-cicek-arka__okuyan" src="<?=$url;?>templates/images/tema/kitap/kirmizi-cicek-kiz.jpg" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===467){ ?>
	<div class="nc-mektup-arka" aria-hidden="true">
		<img class="nc-mektup-arka__iskele" src="<?=$url;?>templates/images/tema/kitap/son-bir-mektup-iskele.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===464){ ?>
	<div class="nc-panayir-arka" aria-hidden="true">
		<img class="nc-panayir-arka__atli" src="<?=$url;?>templates/images/tema/kitap/geceyarisi-panayiri-hayvanlar.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===456){ ?>
	<div class="nc-lizzy-arka" aria-hidden="true">
		<img class="nc-lizzy-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/lizzy-bulut-cocuk.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===454){ ?>
	<div class="nc-pera-arka" aria-hidden="true">
		<img class="nc-pera-arka__yildiz" src="<?=$url;?>templates/images/tema/kitap/pera-yildiz-el.png?v=2" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===436){ ?>
	<div class="nc-neler-arka" aria-hidden="true">
		<img class="nc-neler-arka__kartal" src="<?=$url;?>templates/images/tema/kitap/daha-neler-kartal.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===434){ ?>
	<div class="nc-ogun-arka" aria-hidden="true">
		<img class="nc-ogun-arka__kus" src="<?=$url;?>templates/images/tema/kitap/o-gun-kus.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===373){ ?>
	<div class="nc-okyanus-arka" aria-hidden="true">
		<img class="nc-okyanus-arka__tekne" src="<?=$url;?>templates/images/tema/kitap/okyanus-tekne.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===364){ ?>
	<div class="nc-gunes-arka" aria-hidden="true">
		<img class="nc-gunes-arka__leopar" src="<?=$url;?>templates/images/tema/kitap/gunesi-beklerken-leopar.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===296){ ?>
	<div class="nc-ahsap-arka" aria-hidden="true">
		<img class="nc-ahsap-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/ahsap-kiz.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===297){ ?>
	<div class="nc-su-arka" aria-hidden="true">
		<img class="nc-su-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/su-kiz.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===289){ ?>
	<div class="nc-maksi-arka" aria-hidden="true">
		<img class="nc-maksi-arka__kopek" src="<?=$url;?>templates/images/tema/kitap/mine-maksi-kopek.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===321){ ?>
	<div class="nc-ringo-arka" aria-hidden="true">
		<img class="nc-ringo-arka__kaz" src="<?=$url;?>templates/images/tema/kitap/ringo-kaz.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===293){ ?>
	<div class="nc-toprak-arka" aria-hidden="true">
		<img class="nc-toprak-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/toprak-cocuk.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===343){ ?>
	<div class="nc-gece-arka" aria-hidden="true">
		<img class="nc-gece-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/gece-bahcivani-kiz.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===360){ ?>
	<div class="nc-gokyuzu-arka" aria-hidden="true">
		<img class="nc-gokyuzu-arka__orumcek" src="<?=$url;?>templates/images/tema/kitap/gokyuzunden-orumcek.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===329){ ?>
	<div class="nc-duyu-arka" aria-hidden="true">
		<img class="nc-duyu-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/bes-duyu-kiz.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===354){ ?>
	<div class="nc-ilkkar-arka" aria-hidden="true">
		<img class="nc-ilkkar-arka__cicek" src="<?=$url;?>templates/images/tema/kitap/ilk-kar-cicek.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===356){ ?>
	<div class="nc-aramak-arka" aria-hidden="true">
		<img class="nc-aramak-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/aramak-uzanan.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===450){ ?>
	<div class="nc-gulme-arka" aria-hidden="true">
		<img class="nc-gulme-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/gulme-sandalye.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===355){ ?>
	<div class="nc-sengelmeden-arka" aria-hidden="true">
		<img class="nc-sengelmeden-arka__aile" src="<?=$url;?>templates/images/tema/kitap/sen-gelmeden-aile.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===347){ ?>
	<div class="nc-agac-arka" aria-hidden="true">
		<img class="nc-agac-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/agactaki-top-cocuk.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===348){ ?>
	<div class="nc-fare-arka" aria-hidden="true">
		<img class="nc-fare-arka__fare" src="<?=$url;?>templates/images/tema/kitap/uykusuz-fare-kivrik.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===379){ ?>
	<div class="nc-ejderha-arka" aria-hidden="true">
		<img class="nc-ejderha-arka__ejderha" src="<?=$url;?>templates/images/tema/kitap/usuyen-ejderha.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===371){ ?>
	<div class="nc-renk-arka" aria-hidden="true">
		<img class="nc-renk-arka__tavsan" src="<?=$url;?>templates/images/tema/kitap/renklerin-izinde-tavsan.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===349){ ?>
	<div class="nc-cocuknedir-arka" aria-hidden="true">
		<img class="nc-cocuknedir-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/cocuk-nedir-kiz.jpg" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===363){ ?>
	<div class="nc-zaman-arka" aria-hidden="true">
		<img class="nc-zaman-arka__tren" src="<?=$url;?>templates/images/tema/kitap/zaman-tren-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===301){ ?>
	<div class="nc-bukalemun-arka" aria-hidden="true">
		<img class="nc-bukalemun-arka__araba" src="<?=$url;?>templates/images/tema/kitap/bukalemun-araba-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===194){ ?>
	<div class="nc-yaris-arka" aria-hidden="true">
		<img class="nc-yaris-arka__araba" src="<?=$url;?>templates/images/tema/kitap/yaris-arabasi-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===179){ ?>
	<div class="nc-ispinoz-arka" aria-hidden="true">
		<img class="nc-ispinoz-arka__kuslar" src="<?=$url;?>templates/images/tema/kitap/ispinoz-kuslar-krem2.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===460){ ?>
	<div class="nc-sesimiz-arka" aria-hidden="true">
		<img class="nc-sesimiz-arka__kukla" src="<?=$url;?>templates/images/tema/kitap/sesimiz-kukla-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===446){ ?>
	<div class="nc-emzik-arka" aria-hidden="true">
		<img class="nc-emzik-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/emzik-baloncuk-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===443){ ?>
	<div class="nc-disler-arka" aria-hidden="true">
		<img class="nc-disler-arka__sarilma" src="<?=$url;?>templates/images/tema/kitap/disler-sarilma-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===457){ ?>
	<div class="nc-kelime-arka" aria-hidden="true">
		<img class="nc-kelime-arka__kedi" src="<?=$url;?>templates/images/tema/kitap/kelime-kedi-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===459){ ?>
	<div class="nc-mikrop-arka" aria-hidden="true">
		<img class="nc-mikrop-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/mikrop-kiz-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===458){ ?>
	<div class="nc-eller-arka" aria-hidden="true">
		<img class="nc-eller-arka__kalkan" src="<?=$url;?>templates/images/tema/kitap/eller-kalkan-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===444){ ?>
	<div class="nc-sakinlesme-arka" aria-hidden="true">
		<img class="nc-sakinlesme-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/sakinlesme-cocuk-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===445){ ?>
	<div class="nc-bezler-arka" aria-hidden="true">
		<img class="nc-bezler-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/bezler-cocuk-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===442){ ?>
	<div class="nc-ayaklar-arka" aria-hidden="true">
		<img class="nc-ayaklar-arka__ayak" src="<?=$url;?>templates/images/tema/kitap/ayaklar-ayak-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===244){ ?>
	<div class="nc-sihirli-arka" aria-hidden="true">
		<img class="nc-sihirli-arka__evler" src="<?=$url;?>templates/images/tema/kitap/sihirli-evler-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===200){ ?>
	<div class="nc-kurtar-arka" aria-hidden="true">
		<img class="nc-kurtar-arka__bocek" src="<?=$url;?>templates/images/tema/kitap/renkleri-bocek-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===299){ ?>
	<div class="nc-doga-arka" aria-hidden="true">
		<img class="nc-doga-arka__canlilar" src="<?=$url;?>templates/images/tema/kitap/doga-canlilar-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===207){ ?>
	<div class="nc-sayilar-arka" aria-hidden="true">
		<img class="nc-sayilar-arka__bocek" src="<?=$url;?>templates/images/tema/kitap/sayilar-bocek-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===278){ ?>
	<div class="nc-orman-arka" aria-hidden="true">
		<img class="nc-orman-arka__kulube" src="<?=$url;?>templates/images/tema/kitap/orman-kulube-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===222){ ?>
	<div class="nc-kirpik-arka" aria-hidden="true">
		<img class="nc-kirpik-arka__koyun" src="<?=$url;?>templates/images/tema/kitap/kirpik-koyun-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===183){ ?>
	<div class="nc-hippo-arka" aria-hidden="true">
		<img class="nc-hippo-arka__kus" src="<?=$url;?>templates/images/tema/kitap/hippo-kus-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===248){ ?>
	<div class="nc-olcu-arka" aria-hidden="true">
		<img class="nc-olcu-arka__kaplumbaga" src="<?=$url;?>templates/images/tema/kitap/olcu-kaplumbaga-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===209){ ?>
	<div class="nc-zach-arka" aria-hidden="true">
		<img class="nc-zach-arka__telefon" src="<?=$url;?>templates/images/tema/kitap/zach-telefon-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===208){ ?>
	<div class="nc-ozur-arka" aria-hidden="true">
		<img class="nc-ozur-arka__cocuklar" src="<?=$url;?>templates/images/tema/kitap/ozur-cocuklar-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===210){ ?>
	<div class="nc-azimli-arka" aria-hidden="true">
		<img class="nc-azimli-arka__cocuklar" src="<?=$url;?>templates/images/tema/kitap/azimli-cocuklar-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===283){ ?>
	<div class="nc-deniz-arka" aria-hidden="true">
		<img class="nc-deniz-arka__kiz" src="<?=$url;?>templates/images/tema/kitap/deniz-kizi-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===312){ ?>
	<div class="nc-ay-arka" aria-hidden="true">
		<img class="nc-ay-arka__megafon" src="<?=$url;?>templates/images/tema/kitap/ay-megafon-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===246){ ?>
	<div class="nc-wrong-arka" aria-hidden="true">
		<img class="nc-wrong-arka__hayvanlar" src="<?=$url;?>templates/images/tema/kitap/wrong-hayvanlar-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===211){ ?>
	<div class="nc-unicorn-arka" aria-hidden="true">
		<img class="nc-unicorn-arka__cift" src="<?=$url;?>templates/images/tema/kitap/unicorn-at-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===205){ ?>
	<div class="nc-kulak-arka" aria-hidden="true">
		<img class="nc-kulak-arka__tavsan" src="<?=$url;?>templates/images/tema/kitap/uzun-kulak-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===198){ ?>
	<div class="nc-dot-arka" aria-hidden="true">
		<img class="nc-dot-arka__saat" src="<?=$url;?>templates/images/tema/kitap/dot-saat-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===196){ ?>
	<div class="nc-yavru-arka" aria-hidden="true">
		<img class="nc-yavru-arka__karakter" src="<?=$url;?>templates/images/tema/kitap/yavru-hayir-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===204){ ?>
	<div class="nc-anlas-arka" aria-hidden="true">
		<img class="nc-anlas-arka__cocuklar" src="<?=$url;?>templates/images/tema/kitap/anlas-cocuklar-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===170){ ?>
	<div class="nc-marangoz-arka" aria-hidden="true">
		<img class="nc-marangoz-arka__kedi" src="<?=$url;?>templates/images/tema/kitap/marangoz-kedi-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===201){ ?>
	<div class="nc-ayseven-arka" aria-hidden="true">
		<img class="nc-ayseven-arka__ay" src="<?=$url;?>templates/images/tema/kitap/ay-seven-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===172){ ?>
	<div class="nc-pastaci-arka" aria-hidden="true">
		<img class="nc-pastaci-arka__sahne" src="<?=$url;?>templates/images/tema/kitap/pastaci-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===166){ ?>
	<div class="nc-bahse-arka" aria-hidden="true">
		<img class="nc-bahse-arka__cocuk" src="<?=$url;?>templates/images/tema/kitap/bahse-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===157){ ?>
	<div class="nc-gordugunde-arka" aria-hidden="true">
		<img class="nc-gordugunde-arka__ay" src="<?=$url;?>templates/images/tema/kitap/gordugunde-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if((int)$Rs['id']===330){ ?>
	<div class="nc-balina-arka" aria-hidden="true">
		<img class="nc-balina-arka__balina" src="<?=$url;?>templates/images/tema/kitap/balina-hope-krem.png" alt="">
	</div>
	<?php } ?>
	<?php if($ncGaleriArka){ ?>
	<div class="nc-galeri-arka" aria-hidden="true">
		<img src="<?=$url;?>templates/images/tema/kitap/galeri/<?=$ncUrunId;?>.png" alt="">
	</div>
	<?php } ?>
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

		<?php
		$galeriVar=$resimSayisi>=2;
		$videoAdres=trim((string)$Rs['video']);
		$videoVar=$videoAdres!=='';
		$videoId=youtubeId($videoAdres);
		?>
		<div class="kitap-icerik nc-urun__ust">
			<div class="nc-urun__galeri">
				<div class="kitap-resmi nc-urun__kapak">
					<?=urunBook3D($Rs, $ResimUrl, $baslik, 'detay', false);?>
					<span class="nc-urun__buyut" aria-hidden="true"><i class="fas fa-search-plus"></i></span>
				</div>
				<?php if($galeriVar){ ?>
				<div class="kitap-tanitim nc-urun__kucukler">
					<h2 class="nc-urun__bolum-baslik"><i class="fas fa-images" aria-hidden="true"></i><?php echo _t('product_from_book'); ?></h2>
					<div class="nc-urun__gorsel-kaydirici">
						<button type="button" class="nc-urun__gorsel-ok nc-urun__gorsel-ok--sol" aria-label="Önceki görsel"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
						<div class="tadımlık-görüntüler nc-urun__gorsel-liste">
							<?=$Resimler;?>
						</div>
						<button type="button" class="nc-urun__gorsel-ok nc-urun__gorsel-ok--sag" aria-label="Sonraki görsel"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
					</div>
				</div>
				<?php } ?>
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

				<div class="nc-urun__satin-satir<?php if($videoVar) echo ' nc-urun__satin-satir--cift'; else echo ' nc-urun__satin-satir--tek'; ?>">
				<?php $kampanyaMetni = kampanyaOranMetni(); ?>
				<div class="kitap-fiyat nc-urun__satin<?php if($indirimliGosterim || $kampanyaMetni!=='') echo ' nc-urun__satin--indirimli'; ?>">
					<?php if($kampanyaMetni!==''){ ?>
					<p class="nc-urun__indirim-rozet nc-urun__indirim-rozet--fiyat-karti" role="note"><?php echo htmlspecialchars($kampanyaMetni.' '._t('product_discount_badge'), ENT_QUOTES, 'UTF-8'); ?></p>
					<?php } elseif($indirimliGosterim){ ?>
					<p class="nc-urun__indirim-rozet nc-urun__indirim-rozet--fiyat-karti" role="note">%<?php echo (int)$indirim; ?> <?php echo _t('product_discount_badge'); ?></p>
					<?php } ?>
					<?php if(round((float)$Rs['satisFiyati'])>0){ ?>
					<div class="urunFiyatBilgileri">
						<div class="urunFiyat">
							<?php if(($indirimliGosterim || $kampanyaMetni!=='') && $listeFiyatHam>$satisHam){ ?>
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
				<?php if($videoVar){
					$videoIzleAdres = ($videoId !== '') ? 'https://www.youtube.com/watch?v='.rawurlencode($videoId) : $videoAdres;
				?>
				<div class="nc-urun__video nc-urun__video--yan-kart">
					<h2 class="nc-urun__bolum-baslik nc-urun__bolum-baslik--video nc-urun__bolum-baslik--kisa"><i class="fab fa-youtube" aria-hidden="true"></i><?php echo _t('product_video'); ?></h2>
					<a class="nc-urun__video-kart nc-urun__video-kart--kompakt<?php if($videoId==='') echo ' nc-urun__video-kart--gorselsiz'; ?>" href="<?=htmlspecialchars($videoIzleAdres, ENT_QUOTES, 'UTF-8');?>" target="_blank" rel="noopener noreferrer"<?php if($videoId!=='') echo ' style="background-image:url(\'https://i.ytimg.com/vi/'.htmlspecialchars($videoId, ENT_QUOTES, 'UTF-8').'/mqdefault.jpg\');"'; ?>>
						<span class="nc-urun__video-oynat" aria-hidden="true"><i class="fas fa-play"></i></span>
						<span class="sr-only"><?php echo _t('product_watch_yt'); ?></span>
					</a>
				</div>
				<?php } ?>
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
			</div>
		</div>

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
						<div class="yazar-kitap-resim" style="--kapak:url('<?php echo $kapakResim; ?>')">
							<div class="kitap-kapak-sarmal">
								<a href="<?php echo $benzerKitapUrl; ?>" class="yazar-kitap-gorsel-link" title="<?php echo $benzerBaslik; ?>">
									<?php echo urunBook3D($RsR, urunResim($RsR['seoUrl'],$RsR['id'],true), urunBaslik($RsR)); ?>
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
		function urunDetayGit(Deger,scrollDurum){
			if(typeof scrollDurum === "undefined") scrollDurum = true;
			$(".urunIcerik > div").hide();
			$(".urunIcerik > div").eq(Deger).show();
			$(".urunDetayTab div").removeClass("urunDetayTabSecili");
			$(".urunDetayTab > div").eq(Deger).addClass("urunDetayTabSecili");
			if(scrollDurum === true && $(".urunDetayTab").length){
				var scrollKonum = $(".urunDetayTab").offset().top - 20;
				$("html, body").animate({scrollTop: scrollKonum}, 700);
			}
		}
		function ncGorselKaydirYon(yon){
			var $liste = $(".nc-urun .nc-urun__gorsel-liste");
			if(!$liste.length) return;
			var adim = 108;
			$liste[0].scrollLeft += (yon === "sag" ? adim : -adim);
		}
		var simdikiGorsel = 0;
		var $urunKucukGorseller = $(".nc-urun .nc-urun__gorsel-liste img");
		function ncUrunGorselSec($img){
			if(!$img || !$img.length) return;
			simdikiGorsel = $urunKucukGorseller.index($img);
			if(simdikiGorsel < 0) simdikiGorsel = 0;
			var src = $img.attr("src");
			// İlk görsel ön kapaktır (3D kitap); iç sayfalar eskisi gibi düz gösterilir
			$(".nc-urun .kitap-resmi .book3d").toggleClass("book3d--duz", simdikiGorsel !== 0);
			$(".nc-urun .kitap-resmi img").attr("src", src);
			$(".gorselBuyuk .gorsel").css("background-image", "url(" + src + ")");
			$urunKucukGorseller.removeClass("is-secili");
			$img.addClass("is-secili");
			if($img[0].scrollIntoView){
				try{ $img[0].scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" }); }catch(e){}
			}
		}
		function ncUrunGorselBuyutAc(){
			var src = $(".nc-urun .kitap-resmi img").attr("src");
			if(src) $(".gorselBuyuk .gorsel").css("background-image", "url(" + src + ")");
			$(".gorselBuyuk").fadeIn();
		}
		$(".nc-urun .nc-urun__gorsel-ok--sol").on("click", function(){
			var adet = $urunKucukGorseller.length;
			if(adet > 0){
				var prev = (simdikiGorsel === 0) ? adet - 1 : simdikiGorsel - 1;
				ncUrunGorselSec($urunKucukGorseller.eq(prev));
			}
			ncGorselKaydirYon("sol");
		});
		$(".nc-urun .nc-urun__gorsel-ok--sag").on("click", function(){
			var adet = $urunKucukGorseller.length;
			if(adet > 0){
				var next = (simdikiGorsel >= adet - 1) ? 0 : simdikiGorsel + 1;
				ncUrunGorselSec($urunKucukGorseller.eq(next));
			}
			ncGorselKaydirYon("sag");
		});
		$urunKucukGorseller.on("click", function(){ ncUrunGorselSec($(this)); });
		$(".nc-urun .kitap-resmi img, .nc-urun .nc-urun__kapak, .nc-urun .nc-urun__buyut").on("click", function(e){
			e.preventDefault();
			ncUrunGorselBuyutAc();
		});
		$(".sepeteEkleMobil .miktar select").change(function(){
			$("#miktar").val($(this).val());
		});
		if($(".urunBaslikMobil > .urunBaslik").length && $(".urunBaslik").length){
			$(".urunBaslikMobil > .urunBaslik").html($(".urunBaslik").html());
		}
		$(".gorselBuyuk .kapat").click(function(){
			$(".gorselBuyuk").fadeOut();
		});
		$("#gorselBuyukIleri").click(function(){
			var adet = $urunKucukGorseller.length;
			if(adet < 1) return;
			simdikiGorsel = (simdikiGorsel < adet - 1) ? simdikiGorsel + 1 : 0;
			ncUrunGorselSec($urunKucukGorseller.eq(simdikiGorsel));
		});
		$("#gorselBuyukGeri").click(function(){
			var adet = $urunKucukGorseller.length;
			if(adet < 1) return;
			simdikiGorsel = (simdikiGorsel === 0) ? adet - 1 : simdikiGorsel - 1;
			ncUrunGorselSec($urunKucukGorseller.eq(simdikiGorsel));
		});
	</script>