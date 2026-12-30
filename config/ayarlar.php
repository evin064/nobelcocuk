<?php
//Ayarlar
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
$time="Europe/Minsk";
$url="https://www.nobelcocuk.com/";
$urls="https://www.nobelcocuk.com/";
if(isset($_SERVER['HTTP_HOST']) && preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST'])){
	$url="http://".$_SERVER['HTTP_HOST']."/";
	$urls=$url;
}
$title="Nobel Çocuk Yayınları - En Çok Satan Çocuk Kitapları";
$site="Nobel Çocuk Yayınları";
$keywords="Çocuk,kitap,öykü,roman,hikaye,sesli kitap";
//$description="Çocuk kitapları, sesli kitaplar, en çok okunan çocuk kitapları, en çok satın alınan çocuk kitapları ve daha bir çok kitabı nobelcocukyayinlari.com'da";
$description="Nobel Çocuk Yayınları , Okul Öncesi Kitapları, Eğitici Çocuk Kitapları, Çocuk Bilim Kitapları";
$iletisim="iletisim@nobelcocuk.com";
$defaultLang="tr";
$sayfa=$_GET['sayfa'];
$islem=$_GET['islem'];
$SessionEk="nobelCy_T5c_";
$CookieEk="nobelCy_456f_";
$ipAdres=$_SERVER['REMOTE_ADDR'];
$tarayici=$_SERVER["HTTP_USER_AGENT"];
$tarih=date("Y-m-d");
$saat=date("H:i:s");
$resimMiniKlasor='images/mini/';
$resimKlasor='images/mega/';
$ucretsizKargoLimiti="50.00";
$kargoUcreti="7.00";
$kapidaOdemeUcreti="6.00";
$guvenlikDuzeyi=0;
// Tüm kitaplarda geçerli indirim kampanyası (%). Kitaplar listesinde rozet, kitap sayfasında
// fiyat kutusunda gösterilir. Satış fiyatı liste fiyatından bu oranda düşülür. 0 yapılırsa kampanya kapanır.
$kampanyaOrani=40;
//$siparisDurumlar= array("","Onay Bekliyor","Tedarik Ediliyor","Paket Aşamasında","Teslimatta","İade Aşamasında","İade Edildi","İptal Edildi","Teslim Edildi");
$siparisDurumlar= array("","Onay Bekliyor","Tedarik Ediliyor","Paket Aşamasında","Çıkış Biriminde","Kargoya Verildi","İade Aşamasında","İade Edildi","İptal Edildi","Teslim Edildi");
$array;
?>