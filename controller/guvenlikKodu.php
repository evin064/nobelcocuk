<?php
//Güvenlik Kodu
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
	//$_SESSION[$SessionEk.'_guvenlikKodu'] = substr(rand(111111,99999999),0,6);
	putenv('GDFONTPATH=' . realpath('.'));
	$_SESSION[$SessionEk.'_guvenlikKodu'] = kodUret(6,"sayi");
	$width = 200;
	$height = 65;
	$font="templates/fonts/VLADIMIR.TTF";
	$resim = ImageCreate($width, $height);
	$rand1=rand(0,80);
	$rand2=rand(0,80);
	$rand3=rand(0,80);
	 
	$rand4=rand(130,255);
	$rand5=rand(130,255);
	$rand6=rand(130,255);
	$beyaz = ImageColorAllocate($resim, 255, 255, 255);
	$renk1 = ImageColorAllocate($resim, rand(0,255), rand(0,255), rand(0,255));
	$renk2 = ImageColorAllocate($resim, rand(0,255), rand(0,255), rand(0,255));
	$renk3 = ImageColorAllocate($resim, rand(0,255), rand(0,255), rand(0,255));
	$renk4 = ImageColorAllocate($resim, rand(0,255), rand(0,255), rand(0,255));
	$rand[0] = ImageColorAllocate($resim, $rand1, $rand2, $rand3);
	$rand[1] = ImageColorAllocate($resim, $rand4, $rand5, $rand6);
	$arkarenk=rand(0,1);
	if($arkarenk==0){
		$yazirenk=1;
	}
	else if($arkarenk==1){
		$yazirenk=0;
	}
	ImageFill($resim, 0, 0, $rand[$arkarenk]);
      //ImageString($resim, $font, 24, 5, $_SESSION["kod"], $beyaz);
	imagettftext($resim,30,rand(-30,30),30,40,$rand[$yazirenk],$font,substr($_SESSION[$SessionEk.'_guvenlikKodu'], 0, 2));
	imagettftext($resim,20,rand(-40,40),80,35,$rand[$yazirenk],$font,substr($_SESSION[$SessionEk.'_guvenlikKodu'], 2, 2));
	imagettftext($resim,40,rand(-30,30),110,50,$rand[$yazirenk],$font,substr($_SESSION[$SessionEk.'_guvenlikKodu'], 4, 2));
	//ImageLine($resim, 200, rand(-10,10), 0, rand(10,25), $beyaz);
	ImageLine($resim, 200, rand(-20,20), 0, rand(30,60), $rand[$yazirenk]);
	//ImageLine($resim, 200, -39, 50, 39, $yazirenk);
	//ImageLine($resim, 20, -29, rand(60,90), 59, $rand[$yazirenk]);
	//ImageLine($resim, 130, 50, 60, -45, $renk3);
	//ImageLine($resim, 80, -19, 20, 49, $renk4);
	ImageLine($resim, 20, -29, rand(120,180), 59, $rand[$yazirenk]);
	header("Content-type:image/png");
	ImagePng($resim);
	ImageDestroy($resim);
	//return $_SESSION[$SessionEk.'_guvenlikKodu'];

?>