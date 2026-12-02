<?php
//Giriş Kontrol
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
if(!isset($_SESSION[$SessionEk.'session_id']))
	 die(header ("Location: ".$url."giris-yap/"));
?>