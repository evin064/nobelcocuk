<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
	date_default_timezone_set('Europe/Istanbul');
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
//die(mysql_query("update bulten set durum=false") or die(mysql_error()));


$epostalar=$_POST['epostalar'];
$epostalar=preg_replace('/\s+/','',$epostalar);
$veriler=explode(",",$epostalar);
$veri;
foreach($veriler as $eposta){
	if(!empty($eposta)){
		$tarih=date('Y-m-d H:i:s');
		$ipAdresi=$_SERVER['REMOTE_ADDR'];
		$DbKontrol=mysql_query("select * from bulten where eposta='$eposta'");
		if(mysql_num_rows($DbKontrol)==0){
			$DbKaydet=mysql_query("insert into bulten set eposta='$eposta', ip='$ipAdresi', tarih='$tarih', durum=false, blackList=false");
		}
	}
}
//$Db=mysql_query("Delete fom bulten where id='$id'");
$array['tamam']=$veri;
echo json_encode($array);
?>
