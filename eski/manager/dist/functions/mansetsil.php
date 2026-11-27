<?
	session_start();
	ob_start();
	include('../connect/connect.php');
	if($_SESSION['durum']!="online")	echo "<meta http-equiv=refresh content=0;URL=index.php>";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manşet Sil</title>

</head>

<body>

<div id="page-wrapper">        
<div class="row">
	<div class="col-lg-12">
		<h1 class="page-header">Manşet Sil</h1>
	</div>
</div>

<?PHP
	echo" Silme işlemi gerçekleştiriliyor. Lütfen bekleyin... ";

	$silinecekid = $_GET['id'];
	$sorgu = mysql_query(" SELECT gorsel FROM manset WHERE id='$silinecekid'");
	$sonuc = mysql_fetch_array($sorgu);
	
	mysql_query(" DELETE FROM manset WHERE id='$silinecekid' ");
	unlink("../images/mansetler/".$sonuc['gorsel']."");
	echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=mansetler";
	
?>

</div>


</body>

</html>