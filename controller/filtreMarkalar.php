<?php
//Markalar
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
post('deger');
$deger=str_replace("\\","",$deger);

	if(isset($_POST['filtre'])){
		post('filtre');
		$filtre=str_replace("\\","",$filtre);
		$ozellikSorgu=$filtre;
	}

_dbSorgu($DBMarkalar,"select * from markalar where durum='1' order by marka");
	while($RsM=mysqli_fetch_assoc($DBMarkalar)){
		//_dbSorgu($DBMarkalarToplam,"select id,kategori from urunler where durum='1'".$ozellikSorgu." and (".$deger.") and marka='".$RsM['id']."'");
		
		_dbSorgu($DBMarkalarToplam,"select COUNT(*) from urunler where durum='1'".$ozellikSorgu." and (".$deger.") and marka='".$RsM['id']."'");
	$toplamSorgu = mysqli_fetch_array($DBMarkalarToplam);
		
		if($toplamSorgu[0]>0)
		$filtreYazdirVeriMarkalar.='<li val="marka" deger="'.$RsM['seoUrl'].'"><i class="far fa-square"></i>'.$RsM['marka'].' ('.$toplamSorgu[0].')</li>';
	}
$array['veri']=$filtreYazdirVeriMarkalar;
sonuc();
?>