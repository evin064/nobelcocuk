<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
$par3="";
$odemeparametreleri = array("AuthCode","Response","HostRefNum","ProcReturnCode","TransId","ErrMsg"); 
foreach($_POST as $key => $value)
{
	$check=1;
	for($i=0;$i<6;$i++)
	{
		if($key == $odemeparametreleri[$i])
		{
			$check=0;
			break;
		}	
	}
	if($check == 1)
	{
		
		if($key=="clientIp")
			$clientIp=htmlspecialchars($value, ENT_QUOTES);
		if($key=="clientIp")
			$clientIp=htmlspecialchars($value, ENT_QUOTES);
		if($key=="Fismi")
			$Fismi=htmlspecialchars(str_replace("'","",$value), ENT_QUOTES);
		if($key=="EXTRA_CARDHOLDERNAME")
			$EXTRA_CARDHOLDERNAME=htmlspecialchars($value, ENT_QUOTES);
		if($key=="storetype")
			$storetype=htmlspecialchars($value, ENT_QUOTES);
		if($key=="EXTRA_TRXDATE")
			$EXTRA_TRXDATE=htmlspecialchars($value, ENT_QUOTES);
		if($key=="amount")
			$amount=htmlspecialchars($value, ENT_QUOTES);
		if($key=="taksit")
			$taksit=round($value);
		if($key=="oid")
			$ReturnOid=round($value);
		$par3.= "<tr><td>".$key."</td><td>".$value."</td></tr>";
	}
}
$ReturnOid=round($ReturnOid);
$par3=htmlspecialchars($par3, ENT_QUOTES);
$musteriId=$_SESSION[$SessionEk."kullanici_Id"];
$islemSonuc="";
	 $hashparams = $_POST["HASHPARAMS"];
    	 $hashparamsval = $_POST["HASHPARAMSVAL"];
	 $hashparam = $_POST["HASH"];
         $storekey="3DNobelakademik";
         $paramsval="";
         $index1=0;
	 $index2=0;

	 while($index1 < strlen($hashparams))
	 {
   		$index2 = strpos($hashparams,":",$index1);
		$vl = $_POST[substr($hashparams,$index1,$index2- $index1)];
		if($vl == null)
		$vl = "";
 		$paramsval = $paramsval . $vl; 
		$index1 = $index2 + 1;
	}
	$storekey = "3DNobelakademik";
	$hashval = $paramsval.$storekey;


	$hash = base64_encode(pack('H*',sha1($hashval)));
	
	if($paramsval != $hashparamsval || $hashparam != $hash){
		$_SESSION['kartHata']= "Güvenlik Uyarisi. Sayisal Imza Geçerli Degil";
		$kkSonuc = "Güvenlik Uyarisi. Sayisal Imza Geçerli Degil";
		$kkSonuc=htmlspecialchars($kkSonuc, ENT_QUOTES);
		$DBKKSonuc=mysqli_query($Baglan,"insert into kksonuclari (sonuc,mesaj,tarih,par1,par3,musteriId,token,clientIp,Fismi,EXTRA_CARDHOLDERNAME,storetype,EXTRA_TRXDATE,amount,ReturnOid) VALUES ('0','".$kkSonuc."','".tarih()."','".$par1."','".$par3."','".$musteriId."','".$token."','".$clientIp."','".$Fismi."','".$EXTRA_CARDHOLDERNAME."','".$storetype."','".$EXTRA_TRXDATE."','".$amount."','".$ReturnOid."')") or Hata("KK",mysqli_error($Baglan));
		die('<meta http-equiv="refresh" content="0;URL='.$url.'?sayfa=odemeYap">');
	}
		
 
$mdStatus = $_POST["mdStatus"];
$ErrMsg = $_POST["ErrMsg"];

if($mdStatus =="1" || $mdStatus == "2" || $mdStatus == "3" || $mdStatus == "4")
{	
	$Response = $_POST["Response"];
if ( $Response === "Approved")
{

	  $islemSonuc="tamam";
  	

	  
	  $DBKKSonuc=mysqli_query($Baglan,"insert into kksonuclari (sonuc,tarih,par1,par2,par3,musteriId,token,clientIp,Fismi,EXTRA_CARDHOLDERNAME,storetype,EXTRA_TRXDATE,amount,ReturnOid) VALUES ('".round($mdStatus)."','".tarih()."','".$par1."','".$Response."','".$par3."','".$musteriId."','".$token."','".$clientIp."','".$Fismi."','".$EXTRA_CARDHOLDERNAME."','".$storetype."','".$EXTRA_TRXDATE."','".$amount."','".$ReturnOid."')") or Hata("KK",mysqli_error($Baglan));


}
else
{
	$_SESSION['kartHata']=$ErrMsg;
	$kkSonuc = $ErrMsg;
	$kkSonuc=htmlspecialchars($kkSonuc, ENT_QUOTES);
	$DBKKSonuc=mysqli_query($Baglan,"insert into kksonuclari (sonuc,mesaj,tarih,par1,par2,par3,musteriId,token,clientIp,Fismi,EXTRA_CARDHOLDERNAME,storetype,EXTRA_TRXDATE,amount,ReturnOid) VALUES ('".round($mdStatus)."','".$kkSonuc."','".tarih()."','".$par1."','".$Response."','".$par3."','".$musteriId."','".$token."','".$clientIp."','".$Fismi."','".$EXTRA_CARDHOLDERNAME."','".$storetype."','".$EXTRA_TRXDATE."','".$amount."','".$ReturnOid."')") or Hata("KK",mysqli_error($Baglan));
    die('<meta http-equiv="refresh" content="0;URL='.$url.'?sayfa=odemeYap">');
}

}
else{
	$kkSonuc = "3D islemi onay almadi";
	$kkSonuc=htmlspecialchars($kkSonuc, ENT_QUOTES);
	$DBKKSonuc=mysqli_query($Baglan,"insert into kksonuclari (sonuc,mesaj,tarih,par1,par2,par3,musteriId,token,clientIp,Fismi,EXTRA_CARDHOLDERNAME,storetype,EXTRA_TRXDATE,amount,ReturnOid) VALUES ('".round($mdStatus)."','".$kkSonuc."','".tarih()."','".$par1."','".$Response."','".$par3."','".$musteriId."','".$token."','".$clientIp."','".$Fismi."','".$EXTRA_CARDHOLDERNAME."','".$storetype."','".$EXTRA_TRXDATE."','".$amount."','".$ReturnOid."')") or Hata("KK",mysqli_error($Baglan));
	$_SESSION['kartHata']="3D islemi onay almadı";
	die('<meta http-equiv="refresh" content="0;URL='.$url.'?sayfa=odemeYap">');
}
?>