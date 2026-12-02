<?php
//Filtrele
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
$adresTemizle=str_replace($url,"",$_SERVER['HTTP_REFERER']);
$adresBol=explode("/",$adresTemizle);
$degerler=str_replace("%20"," ",$adresBol[1]);
post('ss');
post('deger');
post('filtre');
$siralama="";
if(!empty($ss))
$siralama="&ss=".$ss;
if($filtre=="kategori"){
	$degerler=str_replace(array("?","#"),"",$adresBol[count($adresBol)-1]);
	if(strstr($degerler,'f=')){
		$degerBol=explode("f=",$degerler);
		$degerBol=$degerBol[count($degerBol)-1];
	}else{
		$degerBol="";
	}
	if(strstr($degerBol,"|".$filtre."=".$deger."|")){
		$degerBol=str_replace("|".$filtre."=".$deger."|","|",$degerBol);
		if($degerBol=="_" || $degerBol=="")
			$adres="";
		else
			$adres="?f=".$degerBol;
	}else{
		if(empty($degerBol))
			$adres='?f=|'.$filtre.'='.$deger.'|';
		else{
			$degerBol.='_|'.$filtre.'='.$deger.'|';
			$adres='?f='.$degerBol;
		}
	}
	if(!empty($adres))
		$adres.=$siralama;
	$sayfaYolu=$adresBol[count($adresBol)-2];
	if(empty($sayfaYolu))
		$sayfaYolu=$adresBol[count($adresBol)-3];
	$array['yonlendir']=$url.$sayfaYolu.'/'.(isset($adres)?$adres:'');
}else{
	$degerler=str_replace(array("?","#"),"",$adresBol[count($adresBol)-1]);
	_dbSorgu($DB,"select * from ozellikler where ozellik='$filtre'",true);
	$Rs=mysqli_fetch_assoc($DB);
	if($filtre!="marka" && $filtre!="stok" && $filtre!="fiyat" && $filtre!="kategori")
	$filtre=$Rs['id'];

	if(strstr($degerler,'f=')){
		$degerBol=explode("f=",$degerler);
		$degerBol=urldecode(explode("&",$degerBol[count($degerBol)-1])[0]);
		if(strstr($degerBol,"|".$filtre."=".$deger."|") && $filtre!="fiyat"){
			$degerBol=trim(str_replace(array("_|".$filtre."=".$deger."|","|".$filtre."=".$deger."|_","|".$filtre."=".$deger."|"),"",$degerBol),"_");
			$adres=($degerBol==="")?"":"?f=".$degerBol;
		}
		else if(strstr($degerBol,"|".$filtre."=")){
			$var0=explode("|".$filtre."=",$degerBol);
			$var1=explode("|",$var0[count($var0)-1]);

			$adres="?f=".str_replace("|".$filtre."=".$var1[0]."|","|".$filtre."=".$deger."|",$degerBol);
		}
		else{
			$degerBol.='_|'.$filtre.'='.$deger.'|';
			$adres='?f='.$degerBol;
		}
		//sonuc('hata',$degerBol);
	}else{
		$adres='?f=|'.$filtre.'='.$deger.'|';
	}
	if(!empty($adres))
	$adres.=$siralama;
	$array['yonlendir']=$url.$adresBol[count($adresBol)-2].'/'.$adres;
}
	sonuc();
//sonuc('hata',$degerler);
?>