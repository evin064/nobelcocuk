<?php
//Güvenlik
if(isset($_SESSION[$SessionEk.'session_id'])){
	//echo md5($_SESSION[$SessionEk.'session_id']);
	$Musteri=$_SESSION[$SessionEk."musteri_Id"];
	$DbYKontrol=mysqli_query($Baglan,"select id,sessionId from musteriler where id='$Musteri' and sessionId='".md5(session_id())."' and durum='1'") or DBHata(mysqli_error());
	if(mysqli_num_rows($DbYKontrol)==0){
		if(isset($_GET['islem'])){
			if($_GET['islem']!="cikis"){
				$array['cikis']="cikis";
				die(json_encode($array));	
			}
			
		}
		else{
			session_destroy();
			die( header ("Location:".$url."index.php?sayfa=giris"));	
		}
		
	}else{
		mysqli_query($Baglan,"update musteriler set sonGiris='".tarih()."', bulunduguSayfa='".simdikiSayfa(true)."' where id='$Musteri'") or DBHata(mysqli_error($Baglan));
	}
	
}
?>