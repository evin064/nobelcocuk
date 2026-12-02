<?php
//Markalar
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
post('deger');
$deger=str_replace("\\","",$deger);
$deger=str_replace("kategori=","urunler.kategori=",$deger);
if(isset($_POST['filtre'])){
	post('filtre');
	$filtre=str_replace("\\","",$filtre);
	$filtre=str_replace("and ","and urunler.",$filtre);
	$ozellikSorgu=$filtre;
}

_dbSorgu($DBMarkalar,"select markalar.marka,markalar.seoUrl from markalar INNER JOIN urunler ON markalar.id=urunler.marka where urunler.durum='1'".$ozellikSorgu." and (".$deger.") order by marka");
//SELECT kitaplar.kitap_isim, yazarlar.yas FROM kitaplar INNER JOIN yazarlar ON kitaplar.yazarid = yazarlar.id
	while($RsM=mysqli_fetch_assoc($DBMarkalar)){
	//	_dbSorgu($DBMarkalarToplam,"select COUNT(*) from urunler where durum='1'".$ozellikSorgu." and (".$deger.") and marka='".$RsM['id']."'");
//	$toplamSorgu = mysqli_fetch_array($DBMarkalarToplam);
		
		//$filtreYazdirVeriMarkalar.='<li val="marka" deger="'.$RsM['seoUrl'].'"><i class="far fa-square"></i>'.$RsM['marka'].' ('.$toplamSorgu[0].')</li>';
		//if($toplamSorgu[0]>0)
		if(!strstr($filtreYazdirVeriMarkalar,'</i>'.$RsM['marka'].'</li>'))
		$filtreYazdirVeriMarkalar.='<li val="marka" deger="'.$RsM['seoUrl'].'"><i class="far fa-square"></i>'.$RsM['marka'].'</li>';
	}
//sonuc('hata','hata');
$array['veri']=$filtreYazdirVeriMarkalar;
sonuc();
?>