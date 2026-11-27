<?php

$Kod=$_GET['kod'];
$id=$_GET['id'];
$ip=$_GET['ip'];
//Nobel
$telefonlar['35']='5544753694';
$telefonlar['3062']='5443010251';
$telefonlar['3077']='5422400691';
$telefonlar['3081']='5412418621';
$telefonlar['3084']='5071065895';
$telefonlar['3086']='5454822236';
$telefonlar['3087']='5422371470';

//Atlas
$telefonlar['3057']='5544753694';
$telefonlar['3063']='5443010251';
$telefonlar['3073']='5422400691';
$telefonlar['3078']='5412418621';
$telefonlar['3079']='5071065895';
$telefonlar['3080']='5454822236';

//NobelYayin
$telefonlar['10165']='5326859993';
$telefonlar['10166']='5323237284';
$telefonlar['10168']='5350452003';
$telefonlar['10171']='5327134292';
$telefonlar['10172']='5415909049';
$telefonlar['10173']='5380459694';
$telefonlar['10174']='5544753694';
$telefonlar['10175']='5337065006';
$telefonlar['1011077']='5337065007';
$telefonlar['1011078']='5350451885';
$telefonlar['1011079']='5389419884';
$telefonlar['1011080']='5345929312';
$telefonlar['1011084']='5422400691';
$telefonlar['1011085']='5071065895';
$telefonlar['1011086']='5359650601';
$telefonlar['1011087']='5350200491';
$telefonlar['1011088']='5412418621';
$telefonlar['1011089']='5546583694';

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
// <usercode>8503021032</usercode>
 //<password>3RUNVABN</password>
//B6A1C9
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
 <![CDATA[Giriş Kodunuz: '.$Kod.' Ip Adresiniz: '.$ip.' ('.$id.')]]>
 </msg>
 <no>'.$telefonlar[$id].'</no>
 </body>
 </mainbody>';

$gelen=XMLPOST('https://api.netgsm.com.tr/sms/send/xml',$xml);
echo $gelen;
?>