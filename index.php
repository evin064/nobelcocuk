<?php
//Ana Sayfa
ob_start();
session_start();
$IncludeSecurity="Ac5g4g8!";
include('config/ayarlar.php');

include('config/veritabani.php');
include('config/fonksiyon.php');
include('config/dil.php');
include('config/book3d.php');
//include('config/guvenlik.php');
include('config/ipKontrol.php');

if(isset($_GET['islem']))
	die(include('include/islem.php'));

include('include/ust.php');

//smsGonder('5412418621','asdasdas');
	include('include/sayfa.php');

	
include('include/alt.php');
include('include/js.php');
?>