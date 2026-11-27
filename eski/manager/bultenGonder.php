<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
	date_default_timezone_set('Europe/Istanbul');
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
//die(mysql_query("update bulten set durum=false") or die(mysql_error()));


$mesaj=$_POST['Mesaj'];
$baslik=$_POST['baslik'];

$Db=mysql_query("select * from bulten where durum=false and blackList=false");
if(mysql_num_rows($Db)==0)
	$array['tamam']="bitti";
	else{
		
	
$Rs=mysql_fetch_assoc($Db);
$ePosta=$Rs['eposta'];
$Id=$Rs['id'];
		
		
		
		
require("plugins/phpmailer/class.phpmailer.php");
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPDebug = 1; // Hata ayıklama değişkeni: 1 = hata ve mesaj gösterir, 2 = sadece mesaj gösterir
$mail->SMTPAuth = true; //SMTP doğrulama olmalı ve bu değer değişmemeli
//$mail->SMTPSecure = 'tls'; // Normal bağlantı için tls , güvenli bağlantı için ssl yazın
$mail->Host = "webmail.nobelyasam.com"; // Mail sunucusunun adresi (IP de olabilir)
$mail->Port = 25; // Normal bağlantı için 587, güvenli bağlantı için 465 yazın
$mail->IsHTML(true);
$mail->SetLanguage("tr", "phpmailer/language");
$mail->CharSet  ="utf-8";
$mail->Username = "bulten@nobelyasam.com"; // Gönderici adresinizin sunucudaki kullanıcı adı (e-posta adresiniz)
$mail->Password = "Tp67?5tq"; // Mail adresimizin sifresi
$mail->SetFrom("bulten@nobelyasam.com", "Nobel Yaşam"); // Mail atıldığında gorulecek isim ve email (genelde yukarıdaki username kullanılır)
$mail->AddAddress($ePosta); // Mailin gönderileceği alıcı adres
$mail->Subject = $baslik; // Email konu başlığı
$mail->Body = $mesaj; // Mailin içeriği
$mail->IsHTML(true);
if(!$mail->Send()){
	$array['hata']= "Email Gönderim Hatasi: ".$mail->ErrorInfo;
} else {
$Guncelle=mysql_query("update bulten set durum=true where id='$Id'") or die(mysql_error());
$DbT=mysql_query("select * from bulten where durum=true and blackList=false");
$DbTT=mysql_query("select * from bulten where blackList=false");
		//sleep(2);

$array['tamam']= "Bülten Gönderiliyor... (".mysql_num_rows($DbT)." / ".mysql_num_rows($DbTT).")";
}
		
		
		

		}
echo json_encode($array);
?>
