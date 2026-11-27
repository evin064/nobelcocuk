<?php

$Kod=$_GET['kod'];
$id=$_GET['id'];
$Ip=$_GET['ip'];
//Nobel
$telefonlar['35']='5544753694';
$telefonlar['3062']='5443010251';
$telefonlar['3077']='5340730691';
$telefonlar['3081']='5412418621';
$telefonlar['3084']='5071065895';
$telefonlar['3086']='5454822236';
$telefonlar['3087']='5422371470';

//Atlas
$telefonlar['3057']='5544753694';
$telefonlar['3063']='5443010251';
$telefonlar['3073']='5340730691';
$telefonlar['3078']='5412418621';
$telefonlar['3079']='5071065895';
$telefonlar['3080']='5454822236';


function XMLPOST($PostAddress,$xmlData)
{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$PostAddress);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,2);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER,0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, Array("Content-Type: text/xml"));
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);
		$result = curl_exec($ch);
		return $result;
}
 $xml='<?xml version="1.0" encoding="UTF-8"?>
 <mainbody>
 <header>
 <company dil="TR">Netgsm</company>        
 <usercode>8503041125</usercode>
 <password>t1#7CQk9</password>
 <type>1:n</type>
 <msgheader>8503041125</msgheader>
 </header>
 <body>
 <msg>
 <![CDATA[Giriş Yapmaya Çalışan: '.$Kod.' Ip: '.$Ip.' ( '.$id.' )]]>
 </msg>
 <no>'.$telefonlar[$id].'</no>
 </body>
 </mainbody>';

$gelen=XMLPOST('https://api.netgsm.com.tr/sms/send/xml',$xml);
echo $gelen;
?>