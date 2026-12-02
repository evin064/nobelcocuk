<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
	date_default_timezone_set('Europe/Istanbul');
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
$testAdres=$_POST['testAdres'];
$ePosta=$_POST['ePosta'];
$baslik=$_POST['baslik'];


//$testAdres='ersoyveysel@gmail.com';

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
$mail->AddAddress($testAdres); // Mailin gönderileceği alıcı adres
$mail->Subject = $baslik; // Email konu başlığı
$mail->Body = $ePosta; // Mailin içeriği
$mail->IsHTML(true);
if(!$mail->Send()){
	$array['hata']= "Email Gönderim Hatasi: ".$mail->ErrorInfo;
} else {
	$array['tamam']= "Email Gonderildi";
}
echo json_encode($array);
?>
