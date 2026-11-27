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
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Kategori Sil</title>

</head>

<body>

<div id="page-wrapper">        
<div class="row">
	<div class="col-lg-12">
		<h1 class="page-header">Kategori Sil</h1>
	</div>
</div>

<?PHP
	echo" Silme işlemi gerçekleştiriliyor. Lütfen bekleyin... ";

	$silinecekid = $_GET['id'];
	
	mysql_query(" DELETE FROM kategoriler WHERE kategori_id='$silinecekid' ");
	echo "<meta http-equiv=refresh content=1;URL=dashboard.php?p=kategoriler ";
	
?>

</div>


</body>

</html>