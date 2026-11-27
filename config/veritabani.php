<?php
//Veritabanı Bağlantısı
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');


date_default_timezone_set($time);
$Baglan=mysqli_connect("localhost","ncyayinuser","x9m*p23B","ncyayinlari_") or die(mysqli_error());
mysqli_query($Baglan,"SET NAMES 'utf8'");
mysqli_query($Baglan,"SET CHARACTER SET 'utf8'");
mysqli_query($Baglan,"SET COLLATION_CONNECTION = 'utf8_turkish_ci'");
$Baglan->set_charset("utf8");


$BaglanBlog=mysqli_connect("localhost","ncyayinuser","x9m*p23B","ncyayinlari_") or die(mysqli_error());
$BaglanBlog->set_charset("utf8");
?>