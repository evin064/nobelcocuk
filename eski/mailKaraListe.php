<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Mail Kara Liste</title>
</head>

<body style="background-color: #CCC; margin: 0px; padding: 0px; font-family: arial;">
<?PHP
	
	if (!empty($_POST)){
		date_default_timezone_set('Europe/Istanbul');
		include('manager/dist/connect/connect.php');
		include("dynamictags.php");
		$mail=mysql_real_escape_string($_POST['mail']);
		// TARİHİ GELEN BLOG YAZISINI YAYINLA BAŞLANGIÇ
		$DB = mysql_query(" SELECT * FROM bulten WHERE eposta ='".$mail."' ");

	

	if(mysql_num_rows($DB)==0){
					$sonuc="E-Posta Adresi Bulunamadı";
			$sonucrenk='A21818';	
	}
				else{
			$Guncelle=mysql_query("update bulten set blackList=true where eposta ='".$mail."'") or die(mysql_error());
			$sonuc="E-Bülten Aboneliğinden çıktınız";
			$sonucrenk='08881E';		
	
	}

		

		
		
		
		echo '<div style="position: fixed; margin-top: -100px; display: block;width: 100%; height: auto; overflow: hidden; z-index: 55;">	<div style="margin: auto; width: 470px; padding: 20px; font-size: 12pt; margin-top: 0px; height: auto; overflow: hidden; text-align: center; border-radius: 10px; background-color: #FFF; color:#'.$sonucrenk.'; margin-bottom: 20px;  font-weight: bold;">'.$sonuc.'</div></div>
	';
		
	}?>
		
	<form action="" method="post">
	<div style="margin: auto; width: 470px; padding: 20px; font-size: 12pt; margin-top: 140px; height: auto; overflow: hidden; text-align: center; border-radius: 10px; background-color: #4F5960; color:#FFF; box-shadow: 0px 0px 10px #555; overflow: hidden;">
	<font style="margin-bottom: 10px; display: block;">E-Bülten aboneliğinden çıkmak için E-Posta Adresinizi girin.</font>
	<input type="text" name="mail" placeholder="E-Posta adresinizi girin..." style="display: block; width: auto; padding: 7px; font-size: 14pt;float:left; width: 290px;">
		<input type="submit" value="Abonelikten Çık" style="display: block; width: auto; padding: 7px; font-size: 14pt;float:left; text-align: center; width: 160px;">
	</div>
	
</form>

</body>
</html>
