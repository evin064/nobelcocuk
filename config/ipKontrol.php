<?php
//Sayfa Üstü
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
_dbSorgu($DbIpGuvenlik,"select ipAdres,durum,guvenlikDuzeyi from ip_kontrol where ipAdres ='$ipAdres'");
$guvenlikDuzeyi=0;
if(mysqli_num_rows($DbIpGuvenlik)>0){
	$RsIpGuvenlik=mysqli_fetch_assoc($DbIpGuvenlik);
	if($RsIpGuvenlik['durum']==0){
		if(isset($_GET['islem']))
			sonuc("hata","Erişiminiz kısıtlanmıştır. Bir yanlışlık olduğunu düşünüyorsanız <b>info@nobelcocuk.com</b> adresine mail atabilirsiniz.");
		die('<div style="text-align: center;margin-top: 10%;"><strong style="font-size: 22pt;display: block;color:#e40b0b;">Erişiminiz kısıtlanmıştır</strong><font style="font-size: 14pt;margin-top: 10px;display: block;">Bir yanlışlık olduğunu düşünüyorsanız <b>info@nobelcocuk.com</b> adresine mail atabilirsiniz.</font></div>');	
	}
	$guvenlikDuzeyi=$Rs['guvenlikDuzeyi'];
}
	
?>