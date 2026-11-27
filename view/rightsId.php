<?php
//Ürün Sayfası
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
$idSorgu="";
if(isset($_GET['id'])){
	get('id');
	$idSorgu=" and id='".$id."'";
}
	

_dbSorgu($Db,"select * from urunler where durum='1' and id='".$id."'");

if(mysqli_num_rows($Db)==0){
echo'<div class="icerikDis">
<div class="urunYok">Aradığınız ürün bulunamadı</div>
</div>';
}else{
$Rs=mysqli_fetch_assoc($Db);
$baslik= $Rs['rights_baslik'];
$fiyat= number_format($Rs['fiyat'],2,',','.');
$indirim=$Rs['indirimOrani'];
$satisFiyati= number_format($Rs['satisFiyati'],2,',','.');
$marka=$Rs['marka'];
$aciklama=$Rs['rights_aciklama'];
//$ozellikler=$Rs['ozellikler'];
//$=$Rs[''];
//$=$Rs[''];


if(!empty($Rs['yazarlar'])){


$yazarBol=explode(",",$Rs['yazarlar']);
$yazarEk="";
if(count($yazarBol)>3)
$yazarEk="lar";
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
	$cizerEk="ler";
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
		$Resimler.='<img src="'.$url.'images/mega/'.$RsResim['resim'].'.jpg">
		';
	}
	

	$Ozellikler=explode("]",$Rs['ozellikler']);
	foreach($Ozellikler as $ozellik){
		if(!empty($ozellik)){
			$ozellik=str_replace("[","",$ozellik);
			$ozellikBol=explode("=",$ozellik);
			_dbSorgu($DbOzellik,"select * from ozellikler where id='".$ozellikBol[0]."'");
			$RsOzellik=mysqli_fetch_assoc($DbOzellik);
			//$ozellikx.= "<div><font>".$RsOzellik['ozellik']."</font><font>".$ozellikBol[1]."</font></div>";
			if($ozellikBol[0]!="17")
			$ozellikx.= '<li>
			<span>'.$RsOzellik['ozellik'].':</span><span>'.$ozellikBol[1].'</span>
			</li>';
			}
	}
$sesliKitap="Yok";
if($Rs['sesliKitap']==1)
$sesliKitap="Var";
?>

<div class="gorselBuyuk">
<div><i class="kapat fas fa-times"></i></div>
<i class="fa fa-chevron-left" aria-hidden="true" id="gorselBuyukGeri"></i>
<i class="fa fa-chevron-right" aria-hidden="true" id="gorselBuyukIleri"></i>
<div class="gorsel" style="background-image:url('<?=$ResimUrl;?>');"></div>

</div>
<div class="kitap-detay" style="min-height:1000px;">
		<div class="container">
			<div class="row">
				<div class="kitap-detay-baslik">
					<a href=""><?=$baslik;?></a>
					<!--<span><?=$baslik;?></span>-->
				</div>
			</div>
		</div>
		<div class="maviCizgi"></div>
		<div class="container">
			<div class="row">
				<div class="kitap-icerik">
					<div class="col">
						<div class="kitap-resmi">
							<img src="<?=$ResimUrl;?>">
						</div>
					</div>
                    <div class="col">
					<div style="width:50px;"></div>
					</div>
					<div class="col" style="padding: 10px;border: 1px solid #ddd;width: 100%;">
                        <span class="aciklamaBaslik" style="padding:0px 5px;/* border:2px solid #FF0000; */font-weight: bold;color: #6f3d82;">About</span>
                        <div class="aciklamaIcerik" style="color:#333">
                        <?=$aciklama?>
                        </div>
					
						
					</div>
                   
				
				</div>
				<div class="kitap-tanitim" style="width:97%;">
					<div class="row">
						<div class="tadımlık-görüntüler">
							<?=$Resimler;?>
						</div>
					</div>
				</div>
				<div class="kitap-aciklamasi">
					<div class="row">
						<div class="col aciklama">
							<div class="">Contact</div>
						</div> 
						<div class="col dugmeKitaptan" style="display:none;">
							<div class="">Contents</div>
						</div> 

						<div class="col tanitim-videosu" style="display:none;"><a href="">Trailer</a></div>
					</div>
				</div>
				<div class="kitap-açıklama">


				<p>If you are a publishing company interested in licensing translation rights for any of our products, please feel free to contact our rights department at the following email address:</p>
<p>nobelkids@nobelyayin.com</p>

<p>For the copyright of academic publications, you can contact the following e-mail address:</p>
<p>rights@nobelyayin.com</p>




<p>
Permissions Department
Nobel Akademik Yayıncılık <br>
Kültür Mah. Kızılırmak Sok. No:74/1-2  Kocatepe Kültür Merkezi <br>
Kızılay - Çankaya Ankara<br>

</p>

				</div>
				<?php
				if(!empty($Rs['kitaptan'])){
					?>
				<div class="kitaptan" style="display:none;">
				<iframe src="https://docs.google.com/viewer?url=<?=$url?>/pdf/kitaptan/<?=$Rs['id']?>.pdf&amp;embedded=true" frameborder="0"></iframe>
				</div>
				<?php
				}?>
									</div>
									</div>
									<div class="maviCizgi"></div>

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
		})
		var simdikiGorsel=0;
		$("#gorselBuyukIleri").click(function(){
			if(simdikiGorsel<$(".tadımlık-görüntüler img").length-1)
			simdikiGorsel++;
			else
			simdikiGorsel=0;
			$(".kitap-resmi img").attr("src",$(".tadımlık-görüntüler img").eq(simdikiGorsel).attr("src"));
			$(".gorselBuyuk .gorsel").css("background-image","url("+$(".tadımlık-görüntüler img").eq(simdikiGorsel).attr("src")+")");
			//$(".tadımlık-görüntüler img").lenght;
		})
		$("#gorselBuyukGeri").click(function(){
			if(simdikiGorsel==0)
			simdikiGorsel=$(".tadımlık-görüntüler img").length-1;
			else
			simdikiGorsel--;
			$(".kitap-resmi img").attr("src",$(".tadımlık-görüntüler img").eq(simdikiGorsel).attr("src"));
			$(".gorselBuyuk .gorsel").css("background-image","url("+$(".tadımlık-görüntüler img").eq(simdikiGorsel).attr("src")+")");
			//$(".tadımlık-görüntüler img").lenght;
		})
	</script>