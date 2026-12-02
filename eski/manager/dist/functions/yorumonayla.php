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
    <title>Yorum Onayla</title>

</head>

<body>

<div id="page-wrapper">        
<div class="row">
	<div class="col-lg-12">
		<h1 class="page-header">Yorum Onayla</h1>
	</div>
</div>

<?PHP
	echo" Onaylama işlemi gerçekleştiriliyor. Lütfen bekleyin... ";

	$getid = $_GET['id'];
	
	mysql_query(" UPDATE yorumlar SET onay=1 WHERE id = '$getid' ");
	echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=yorumlar";
	
?>

</div>


</body>

</html>