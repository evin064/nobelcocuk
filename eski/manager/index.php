<?
	ob_start();
	session_start();
	include('dist/connect/connect.php');
	if($_SESSION['durum']=="online")
	{
		echo "<meta http-equiv=refresh content=0;URL=dashboard.php>";
	}
	else
	{
		echo "<meta http-equiv=refresh content=0;URL=giris.php>";
	}
?>
