<?php
//Sayfa İçerikleri
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

if(isset($_GET['model']))
	$klasor="model/";
else
	$klasor="controller/";

$IslemSayfalar = array('index',
					   'aramaYap',
					   'filtreMarkalar',
					   'filtreMarkalar2',
					   'filtrele',
					   'guvenlikKodu',
					   'siteHaritasi',
					   'basvuruYap',
					   'indir',
					   'basvuruMailGonder',
					   'yorumYaz'
					  );
$sayfaIslemVarYokDurum=false;
foreach($IslemSayfalar as $veri){
	if($islem==$veri)
		$sayfaIslemVarYokDurum=true;
}
if($sayfaIslemVarYokDurum=="true"){
	if(file_exists($klasor.$islem.'.php'))
		include($klasor.$islem.'.php');
	else{
	$array['hata']="hata";
	$array['mesaj']="sayfa bulunamadı!";
	echo json_encode($array);	
	}
}	
else{
	$array['hata']="hata";
	$array['mesaj']="sayfa bulunamadı!";
	echo json_encode($array);
}
?>