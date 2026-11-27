<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
	date_default_timezone_set('Europe/Istanbul');
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
//die(mysql_query("update bulten set durum=false") or die(mysql_error()));


$id=$_POST['id'];

$Db=mysql_query("Delete from bulten where id='$id'");
$array['tamam']='tamam';
echo json_encode($array);
?>
