<?php
//Arama Yap
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
post('arama');


//levenshtein
//_dbSorgu($DBToplam,"select * from urunler where baslik like '%$arama%' or barkod like '%$arama%'");
//_dbSorgu($DB,"select * from urunler where baslik like '%$arama%' or barkod like '%$arama%' LIMIT 10");

// _dbSorgu($DBXXX,"SELECT * from urunler order by id");
// while($RsXXXX=mysqli_fetch_assoc($DBXXX)){

// 	$aramaXXX=$RsXXXX['arama'];

// 	$aramaXXX=str_replace("-","",$aramaXXX);
// $aramaXXX=str_replace("'","",$aramaXXX);
// $aramaXXX=str_replace('"','',$aramaXXX);
// $aramaXXX=str_replace(" ","",$aramaXXX);
// $aramaXXX=str_replace("-","",$aramaXXX);
// $aramaXXX=str_replace(".","",$aramaXXX);
// $aramaXXX=str_replace(",","",$aramaXXX);
// $aramaXXX=seoUrl($aramaXXX);

// _dbSorgu($DBXXXG,"UPDATE urunler set arama='".$aramaXXX."' where id='".$RsXXXX['id']."'");
// }
$seoArama=str_replace("-","",$arama);
$seoArama=str_replace("'","",$seoArama);
$seoArama=str_replace('"','',$seoArama);
$seoArama=str_replace(" ","",$seoArama);
$seoArama=str_replace("-","",$seoArama);
$seoArama=str_replace(".","",$seoArama);
$seoArama=str_replace(",","",$seoArama);
$seoArama=seoUrl($seoArama);


	_dbSorgu($DBToplam,"select * from urunler where (arama LIKE '%".addslashes($seoArama)."%' or baslik LIKE '%".$arama."%' or ozellikler LIKE '%".$arama."%' or aciklama LIKE '%".addslashes($seoArama)."%') and durum ='1'");
	_dbSorgu($DB,"select * from urunler where (arama LIKE '%".addslashes($seoArama)."%' or baslik LIKE '%".$arama."%' or ozellikler LIKE '%".$arama."%' or aciklama LIKE '%".addslashes($seoArama)."%') and durum ='1' LIMIT 10");

	_dbSorgu2($DBToplam2,"select * from blog_yazilar where (arama LIKE '%".addslashes($seoArama)."%' or baslik LIKE '%".$arama."%' or aciklama LIKE '%".addslashes($seoArama)."%') and durum ='1'");
	_dbSorgu2($DB2,"select * from blog_yazilar where (arama LIKE '%".addslashes($seoArama)."%' or baslik LIKE '%".$arama."%' or aciklama LIKE '%".addslashes($seoArama)."%') and durum ='1' LIMIT 10");



if(mysqli_num_rows($DBToplam)==0 && mysqli_num_rows($DBToplam2)==0){
	$veri='<div class="aramaSonucBos">Sonuç bulunamadı</div>';
}else{
	while($Rs=mysqli_fetch_assoc($DB)){
		$veriler.='<li><a href="'.$url.$Rs['seoUrl'].'_'.$Rs['id'].'.html" style="background-image:url(\''.urunResim($Rs['seoUrl'],$Rs['id'],true,'mini').'\');"><font>'.$Rs['baslik'].'</font></a></li>';
	}
	while($Rs2=mysqli_fetch_assoc($DB2)){
		_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs2['id']."'");
		$RsGorsel=mysqli_fetch_assoc($DBGorsel);
		
		$veriler2.='<li><a href="'.$url.'blog/'.$Rs2['seoUrl'].'.html" style="background-size: 60px auto;background-image:url(\'https://blog.nobelcocuk.com/images/mega/'.$RsGorsel['kod'].'.jpg\');"><font>'.kisalt($Rs2['baslik'],45).'</font></a></li>';
	}
	if(!empty($veriler2)){
		$veriler2='<hr><div style="text-align:left;padding-left:10px;"><strong>Blog</strong><hr></div>'.$veriler2;
		if(!empty($veriler))
		$veriler='<hr><div style="text-align:left;padding-left:10px;"><strong>Kitap</strong><hr></div>'.$veriler;
	}
	
	$veri='<font>Toplam '.(mysqli_num_rows($DBToplam)+mysqli_num_rows($DBToplam2)).' adet sonuç bulundu</font>
	<ul>'.$veriler.$veriler2.'</ul>
	';
}
//<a href="'.$url.seoUrl($arama).'-icerikli-urunler/?bul='.$arama.'">Tüm sonuçlar için tıklayın</font>
$array['veri']=$veri;
sonuc();
?>