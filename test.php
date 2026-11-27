<?php
$id=$_GET['id'];
//echo $id;
//die();
date_default_timezone_set($time);
$Baglan=mysqli_connect("localhost","ncyayinuser","x9m*p23B","ncyayinlari_") or die(mysqli_error());
mysqli_query($Baglan,"SET NAMES 'utf8'");
mysqli_query($Baglan,"SET CHARACTER SET 'utf8'");
mysqli_query($Baglan,"SET COLLATION_CONNECTION = 'utf8_turkish_ci'");
$Baglan->set_charset("utf8");


$DB=mysqli_query($Baglan,"select * from kitaplar where seslendirme='".$id."'");
$Rs=mysqli_fetch_assoc($DB);
$baslik=$Rs['baslik'];
?>

<div style="font-size:30pt;margin:50px auto; text-align:center; font-weight:bold;"><?=$baslik?></div>