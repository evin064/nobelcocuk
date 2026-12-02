<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Kurumsal</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>

<body>


<!-- Kurumsal -->
<div class="contact-form">
	<div class="bookdetail-title">KURUMSAL</div>
    <div class="kurumsal-description">
    <?PHP
		$metin = mysql_fetch_array(mysql_query(" SELECT * FROM hakkimizda WHERE id = 1 "));
		echo $metin['hakkimizda'];
	?>
	</div>

</div>


<!-- Banner -->
<div class="banner">
	<?PHP
		$banner = mysql_fetch_array(mysql_query(" SELECT * FROM banner WHERE id = 1 "));
		echo('<a href="'.$banner['url'].'" target="_blank"><img src="img/banner/'.$banner['gorsel'].'" /></a> ');
	?>
</div>


<!-- Satış Noktaları -->
<div class="contact-form">
	<div class="bookdetail-title">SATIŞ NOKTALARI</div>
    <div class="kurumsal-description">
    <?PHP
		$metin = mysql_fetch_array(mysql_query(" SELECT * FROM hakkimizda WHERE id = 2 "));
		echo $metin['hakkimizda'];
	?>
	</div>

</div>


</body>
</html>