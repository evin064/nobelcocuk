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



$urunSayisi=mysqli_num_rows($DBToplam);
$blogSayisi=mysqli_num_rows($DBToplam2);
$veriler='';
$veriler2='';

if($urunSayisi==0 && $blogSayisi==0){
	$veri='<div class="aramaSonucBos">'.htmlspecialchars(_t('search_no_results'), ENT_QUOTES, 'UTF-8').'</div>';
}else{
	while($Rs=mysqli_fetch_assoc($DB)){
		$veriler.='<li><a href="'.$url.$Rs['seoUrl'].'_'.$Rs['id'].'.html"><span class="aramaSonuc__gorsel" style="background-image:url(\''.urunResim($Rs['seoUrl'],$Rs['id'],true,'mini').'\');"></span><span>'.urunBaslik($Rs).'</span></a></li>';
	}
	while($Rs2=mysqli_fetch_assoc($DB2)){
		_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".(int)$Rs2['id']."'");
		$RsGorsel=mysqli_fetch_assoc($DBGorsel);
		$gorsel=!empty($RsGorsel['kod']) ? ' style="background-image:url(\''.$url.'images/blog/small/'.$RsGorsel['kod'].'.jpg\');"' : '';

		$veriler2.='<li><a href="'.$url.'blog/'.$Rs2['seoUrl'].'.html"><span class="aramaSonuc__gorsel aramaSonuc__gorsel--blog"'.$gorsel.'></span><span>'.kisalt($Rs2['baslik'],45).'</span></a></li>';
	}

	$veri='<div class="aramaSonucToplam">'.htmlspecialchars(sprintf(_t('search_total'), $urunSayisi+$blogSayisi), ENT_QUOTES, 'UTF-8').'</div>';
	if($veriler!=='')
		$veri.='<div class="aramaSonucGrup">'.htmlspecialchars(_t('search_books'), ENT_QUOTES, 'UTF-8').'</div><ul>'.$veriler.'</ul>';
	if($veriler2!=='')
		$veri.='<div class="aramaSonucGrup">'.htmlspecialchars(_t('search_blog'), ENT_QUOTES, 'UTF-8').'</div><ul>'.$veriler2.'</ul>';
}
//<a href="'.$url.seoUrl($arama).'-icerikli-urunler/?bul='.$arama.'">Tüm sonuçlar için tıklayın</font>
$array['veri']=$veri;
sonuc();
?>