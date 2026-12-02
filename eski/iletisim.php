<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>İletişim</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>

<body>


<!-- Contact Form -->
<div class="contact-form">
<div class="bookdetail-title">İLETİŞİM</div>

</div>



<!-- İletişim Formu -->
<div class="blog-white">
	<div class="iletisim-text-center">  
        <div class="blog-title">Bize Ulaşın;</div>
        <div class="blog-content">
		<form class="defaultform" method="POST">
            <div class="formsatir"><input class="formtextbox" name="adsoyad" type="text" value="Ad & Soyad" onfocus="if(this.beenchanged!=true){ this.value = ''}" onblur="if(this.beenchanged!=true) { this.value='Ad & Soyad' }" onchange="this.beenchanged = true;" /></div>
            
            <div class="formsatir"><input class="formtextbox" name="eposta" type="text" value="E-posta adresi" onfocus="if(this.beenchanged!=true){ this.value = ''}" onblur="if(this.beenchanged!=true) { this.value='E-posta adresi' }" onchange="this.beenchanged = true;" /></div>
            
            <div class="formsatir2">
        <textarea class="formtextarea" name="mesaj" cols="" rows="" onfocus="if(this.beenchanged!=true){ this.value = ''}" onblur="if(this.beenchanged!=true) { this.value='Mesajınız' }" onchange="this.beenchanged = true;">Mesajınız</textarea></div>
        
        
        <div class="formsatir3" align="center"><input class="formbutton" value="GÖNDER" name="gonder" type="submit" /></div>
        
        </form>
        
        <?PHP
		if(isset($_POST['gonder']))
		{
			$adsoyad = mysql_real_escape_string($_POST['adsoyad']);
			$eposta = mysql_real_escape_string($_POST['eposta']);
			$mesaj = mysql_real_escape_string($_POST['mesaj']);
			$ip =  $_SERVER['REMOTE_ADDR'];
			$tarih = date('d.m.Y H:i:s');
			
			//mysql_query(" INSERT INTO gelenkutusu(adsoyad,eposta,mesaj,ip) VALUES('$adsoyad','$eposta','$mesaj','$ip') ");
			
			require("class.phpmailer.php");
			$mail = new PHPMailer();
			$mail->IsSMTP();
			$mail->SMTPDebug = 1;
			$mail->SMTPAuth = true;
			$mail->SMTPSecure = 'TLS';
			$mail->Host = "mail.nobelyasam.com";
			$mail->Port = 587;
			$mail->IsHTML(true);
			$mail->SetLanguage("tr", "phpmailer/language");
			$mail->CharSet  ="utf-8";
			$mail->Username = "sistem@nobelyasam.com"; 												// Gönderici Adresi
			$mail->Password = "s123456**";															// Gönderici Şifresi
			$mail->SetFrom("info@nobelcocukyayinlari.com", "Nobel Çocuk Yayınları"); 								// Görünecek Ad Soyad
			$mail->AddAddress("info@nobelcocukyayinlari.com"); 												// Alıcı Adresi
			$mail->Subject = "Site İletişim Mesajı"; 												// Posta Konu Başlığı
			$mail->Body = "Gönderen: <b>".$adsoyad."</b> <br> E-Posta Adresi: <b>".$eposta."</b><br>Tarih: <b>".$tarih."</b><br>IP Adresi: <b>".$ip."</b><br><br><b>Mesajı:</b><br>".$mesaj;
			$mail->Send();
			
			echo '<script>alert("Mesajınız gönderilmiştir. En kısa sürede dönüş yapacağız. Teşekkürler");</script>';
		}
		?>
        
    	</div>
	</div>
</div>




<!-- Newsletter -->
<div class="newsletter">
	<div class="newsletter-center">
    <form class="defaultform" name="bultenform" method="POST">
    	<div class="newsletter-text"><font>E-Posta</font><font> Bülteni</font></div>
       	<div class="newsletter-text"><input class="newsletter-input" type="text" name="eposta" value="E-posta adresini gir." onfocus="if(this.beenchanged!=true){ this.value = ''}" onblur="if(this.beenchanged!=true) { this.value='E-posta adresini gir.' }" onchange="this.beenchanged = true;" /></div>
        <div class="newsletter-text"><input class="newsletter-button" name="epostakaydet" type="submit" value="KAYDET"  /></div>
	</form>
	<?PHP
	if(isset($_POST['epostakaydet']))
	{
		$eposta = mysql_real_escape_string($_POST['eposta']);
		$ip =  $_SERVER['REMOTE_ADDR'];
		mysql_query(" INSERT INTO bulten(eposta,ip) VALUES('$eposta','$ip') ");
		echo '<script>alert("E-postanız kaydedilmiştir. Teşekkürler.");</script>';
	}
  ?>
</div>



<!-- İletişim -->
<div class="blog">
	<div class="iletisim-text-center">  
        <div class="blog-title">Nobel Çocuk Yayınları</div>
        <div class="blog-content">
			<?PHP
				$iletisim = mysql_fetch_array(mysql_query(" SELECT * FROM iletisim WHERE id = '1' "));
				echo "<strong>E-Posta:</strong>&nbsp; ".$iletisim['eposta']."<br>";
				echo "<strong>Telefon:</strong>&nbsp; ".$iletisim['telefon']."<br>";
				echo "<strong>Fax:</strong>&nbsp; ".$iletisim['fax']."<br>";
				echo "<strong>Adres:</strong>&nbsp; ".$iletisim['adres']."<br>";
			?>
    	</div>
	</div>
</div>


</body>
</html>