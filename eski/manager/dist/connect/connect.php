<?
$host = "localhost";
$kullanici = "ncyayinlari";
$sifre = "H8?9y0it";
$veritabani = "ncyayinlari";

$baglan = @mysql_connect($host,$kullanici,$sifre);
$veritabani = @mysql_select_db($veritabani,$baglan);
?>