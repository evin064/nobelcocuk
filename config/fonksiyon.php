<?php
//Fonksiyonlar
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
function post($Deger){
	global $Baglan;
		$GLOBALS[$Deger] = $Baglan->real_escape_string(strip_tags($_POST[$Deger]));
}
function get($Deger){
	global $Baglan;
$GLOBALS[$Deger] = $Baglan->real_escape_string(strip_tags($_GET[$Deger]));
}
function url(){
	global $url;
	echo $url;
}
function tarihTR($Deger){
	$aylar = array("Ocak","Şubat","Mart","Nisan","Mayıs","Haziran","Temmuz","Ağustos","Eylül","Ekim","Kasım","Aralık");
	
	$Bol=explode("-",$Deger);
	$sonuc= $Bol[2]." ".$aylar[round($Bol[1])-1]." ".$Bol[0];
	return $sonuc;
}
function kisalt($kelime, $str = 10)
{
if (strlen($kelime) > $str)
{
	if (function_exists("mb_substr")) $kelime = mb_substr($kelime, 0, $str, "UTF-8").'..';
		else $kelime = substr($kelime, 0, $str).'..';
}
	return $kelime;
}
function ara($bas, $son, $yazi)
{
    @preg_match_all('/' . preg_quote($bas, '/') .
    '(.*?)'. preg_quote($son, '/').'/i', $yazi, $m);
    return @$m[1];
}
function tarayiciBul(){
	$tarayici=$_SERVER["HTTP_USER_AGENT"];
    if(preg_match('/MSIE/i',$tarayici) && !preg_match('/Opera/i',$tarayici)) 
     { 
         $bname = 'Internet Explorer'; 
         $ub = "MSIE"; 
     } 
     elseif(preg_match('/Firefox/i',$tarayici)) 
     { 
         $bname = 'Mozilla Firefox'; 
         $ub = "Firefox"; 
     } 
     elseif(preg_match('/Chrome/i',$tarayici)) 
     { 
         $bname = 'Google Chrome'; 
         $ub = "Chrome"; 
     } 
     elseif(preg_match('/Safari/i',$tarayici)) 
     { 
         $bname = 'Apple Safari'; 
         $ub = "Safari"; 
     } 
     elseif(preg_match('/Opera/i',$tarayici)) 
     { 
         $bname = 'Opera'; 
         $ub = "Opera"; 
     } 
     elseif(preg_match('/Netscape/i',$tarayici)) 
     { 
         $bname = 'Netscape'; 
         $ub = "Netscape"; 
     } 
	return $ub;
}
function IsletimSistemiBul(){
	$Deger=$_SERVER["HTTP_USER_AGENT"];
	if (preg_match('/linux/i', $Deger)) {
         $IsletimSistemi = 'linux';
     }
     elseif (preg_match('/macintosh|mac os x/i', $Deger)) {
         $IsletimSistemi = 'mac';
     }
     elseif (preg_match('/windows|win32/i', $Deger)) {
         $IsletimSistemi = 'windows';
     }
	return $IsletimSistemi;
}
function mailGonder($Adres=null,$Baslik=null,$Mesaj=null){
	if(!empty($Adres) && !empty($Baslik) && !empty($Mesaj)){
		require("class.phpmailer.php");
		$mail = new PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPDebug =0; // Hata ayıklama değişkeni: 1 = hata ve mesaj gösterir, 2 = sadece mesaj gösterir
		$mail->SMTPAuth = true; //SMTP doğrulama olmalı ve bu değer değişmemeli
		$mail->SMTPSecure = false; // Normal bağlantı için tls , güvenli bağlantı için ssl yazın
		$mail->Host = "webmail.nobelcocuk.com"; // Mail sunucusunun adresi (IP de olabilir)
		$mail->Port = 25; // Normal bağlantı için 587, güvenli bağlantı için 465 yazın
		$mail->IsHTML(true);
		$mail->SetLanguage("tr", "phpmailer/language");
		$mail->CharSet  ="utf-8";
		$mail->Username = "bilgi@nobelcocuk.com"; // Gönderici adresinizin sunucudaki kullanıcı adı (e-posta adresiniz)
		$mail->Password = "sCaTF_A53&"; // Mail adresimizin sifresi
		$mail->SetFrom("bilgi@nobelcocuk.com", "Nobel Çocuk"); // Mail atıldığında gorulecek isim ve email (genelde yukarıdaki username kullanılır)
		$mail->AddAddress($Adres); // Mailin gönderileceği alıcı adres
		$mail->Subject = $Baslik; // Email konu başlığı
		$mail->Body = $Mesaj; // Mailin içeriği
		if(!$mail->Send()){
			//Hata('MAIL',$mail->ErrorInfo);
			//return 0;
		} else {
			//return 1;
		}	
	}
}
function smsGonder($telefon,$mesaj){
	if(!empty($telefon) && !empty($mesaj)){
		$mesaj = html_entity_decode($mesaj, ENT_COMPAT, "UTF-8"); 
		$mesaj = rawurlencode($mesaj); 
		$username = "8503041125"; //
		$password = urlencode("t1#7CQk9"); //

		$url= "https://api.netgsm.com.tr/sms/send/get/?usercode=".$username."&password=".$password."&gsmno=".$telefon."&message=".$mesaj."&msgheader=8503041125&dil=TR";

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$http_response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);	
	}
}
////////////POST KONTROL
function GuvenlikKontrol($deger, $kontrolTuru, $zorunlu, $deger1, $deger2, $hataMesaji){
	if($zorunlu==true){
		if (empty($deger)){
			return $hataMesaji." boş olamaz.</br>";
			return false;
		}
	}
	if ($kontrolTuru=="mail"){
		if (!empty($deger)){
			if(strlen($deger) < 9 || strlen($deger) > 35){
				return "Lütfen geçerli bir ".$hataMesaji." adresi girin.</br>";
			}
			elseif(!strstr($deger,"@")){
					return "Lütfen geçerli bir ".$hataMesaji." adresi girin.</br>";
				}
			elseif(!strstr($deger,".")){
				return "Lütfen geçerli bir ".$hataMesaji." adresi girin.</br>";
			}
		}
	}
	elseif ($kontrolTuru=="sifre"){
		if (!empty($deger)){
			if(strlen($deger) < $deger1 || strlen($deger) > $deger2){
				return $hataMesaji." en az ".$deger1." en fazla ".$deger2." karakter olabilir.</br>";
			}
		}
	}
	elseif ($kontrolTuru=="metin"){
		if($zorunlu==true || !empty($deger)){
			if(strlen($deger) < $deger1){
				return $hataMesaji." en az ".$deger1." karakter olmalıdır.</br>";
			}
			if($deger2 !== '' && $deger2 !== null && (int)$deger2 > 0 && strlen($deger) > (int)$deger2){
				return "Geçerli bir ".$hataMesaji." girin</br>";
			}
		}
	}
	elseif ($kontrolTuru=="sayi"){
		if (!empty($deger)){
			if(round($deger) < $deger1 || round($deger) > $deger2){
				//return $hataMesaji." en küçük ".$deger1." en büyük".$deger2." olabilir.</br>";
				return "Geçerli bir ".$hataMesaji." girin</br>";
			}
		}
	}
	elseif ($kontrolTuru=="Kategori"){
		if (empty($deger)){
			return $hataMesaji." Seçmediniz.</br>";
		}
		elseif(round($deger) <= $deger1 || round($deger) >= $deger2){
			return "Geçerli bir kategori seçin.</br>";
		}
	}
	elseif ($kontrolTuru=="id"){
		_dbSorgu($RsUrunKontrol,"select id from ".$deger1." where ".$deger2."='$deger'");
		_dbSonucKontrol($RsUrunKontrol,0,$hataMesaji.' Bulunamadı');
	}
}
function hataKontrol($Kontrol){
	$error="";
	$Mesajlar="";
	for ($i=0; $i < count($Kontrol); $i++){
if ($Kontrol[$i]!=""){
	$error="1";
	if($Mesajlar!="")
		$Mesajlar.="<br>";
	$Mesajlar.=$Kontrol[$i];
}
		
}
////////////////////
if ($error!="")
{
$array['hata']=$Mesajlar;
$array['mesaj']=$Mesajlar;
	//echo json_encode($array);
	
	die(json_encode($array));
}
}
function ucretsizKargoLimit($Deger){
	global $ucretsizKargoLimiti,$kargoUcreti;
	if($Deger>$ucretsizKargoLimiti)
		return '0.00';
	else
		return $kargoUcreti;
}
// Kitaplardan çizimler: templates/images/tema/cizim/ (.png dosyalarının zemini silinmiştir)

// Sayfa başlığı bandı: ortada kitaplardan bir çizim; başlık yazısı ekranda gizli, HTML'de durur.
// $cizim verilmezse bant hiç çıkmaz, yalnız gizli başlık yazılır.
// $renk: yesil | kum | gece | gok | duvar | sis   $durus: tam (ayakları görünen) | kesik (alttan bandın dalgası keser)
function ncUst($baslik, $alt = '', $cizim = '', $renk = 'yesil', $durus = 'tam'){
	global $url;
	$yazi = '<div class="nc-ust__yazi"><h1>'.htmlspecialchars($baslik, ENT_QUOTES, 'UTF-8').'</h1>';
	if ($alt !== '') $yazi .= '<p>'.htmlspecialchars($alt, ENT_QUOTES, 'UTF-8').'</p>';
	$yazi .= '</div>';
	if ($cizim === '') { echo $yazi; return; }
	$ad = substr($cizim, 0, strrpos($cizim, '.'));
	echo '<section class="nc-ust nc-ust--'.$renk.'"><div class="nc-ust__ic">'.$yazi.'<img class="nc-ust__cizim nc-ust__cizim--'.$durus.' nc-ust__cizim--'.$ad.'" src="'.$url.'templates/images/tema/cizim/'.$cizim.'" alt="" aria-hidden="true"></div></section>';
}

function DBHata($Deger){
	if(!empty($Deger)){
		global $Baglan;
		$DD=$Baglan->real_escape_string($Deger);
		$array['hata']="Veritabanına bağlanırken bir hata ile karşılaşıldı. Sistem yöneticiniz ile iletişime geçin.";
		$array['mesaj']="Veritabanına bağlanırken bir hata ile karşılaşıldı. Sistem yöneticiniz ile iletişime geçin.";
		
		Hata('DB',$DD);
		die(json_encode($array));
	}
}
function DBHata2($Deger){
	if(!empty($Deger)){
		global $BaglanBlog;
		$DD=$BaglanBlog->real_escape_string($Deger);
		$array['hata']="Veritabanına bağlanırken bir hata ile karşılaşıldı. Sistem yöneticiniz ile iletişime geçin.";
		$array['mesaj']="Veritabanına bağlanırken bir hata ile karşılaşıldı. Sistem yöneticiniz ile iletişime geçin.";
		
		Hata('DB',$DD);
		die(json_encode($array));
	}
}
function Hata($hataTuru,$DD){
	global $sayfa,$islem,$Baglan,$tarih,$saat;
	$hataIslem=$sayfa.$islem;

	$DB=mysqli_query($Baglan,"select * from hatalar where hataTuru='".$hataTuru."' and hataSayfasi='".simdikiSayfa()."' and hataIslemi='".$hataIslem."' and hataMesaji='$DD' and tarih='$tarih' and ipAdres='".ipAdres()."'");
		if(mysqli_num_rows($DB)==0){
			mysqli_query($Baglan,"insert into hatalar (hataTuru,hataSayfasi,hataIslemi,uye,hataMesaji,tarih,saat,ipAdres) VALUES ('".$hataTuru."','".simdikiSayfa()."','$hataIslem','".musteri()."','".$DD."','$tarih','$saat','".ipAdres()."')");
		}
}
function ipIsle(){
	global $ipAdres, $array,$guvenlikDuzeyi;
	_dbSorgu($Db,"select * from ip_kontrol where ipAdres ='$ipAdres'");
	if(mysqli_num_rows($Db)==0)
	_dbSorgu($DbKaydet,"insert into ip_kontrol (ipAdres,durum,guvenlikDuzeyi,tarih) VALUES ('$ipAdres','1','1','".time()."')");
	else{
		$Rs=mysqli_fetch_assoc($Db);
		$Hata=$Rs['guvenlikDuzeyi'];
		$Hata++;
		$durum=1;
		if($Hata>20)
			$guvenlikDuzeyi=1;
		if($Hata>50)
			$durum=0;
			
		_dbSorgu($DbGuncelle,"update ip_kontrol SET guvenlikDuzeyi='$Hata',durum='$durum' where ipAdres ='$ipAdres'");
		
		if($durum==0){
			$array['yonlendir']="yenile";
			sonuc("hata","Girişiniz durdurulmuştur.");
		}
			
	}
}


function sonuc($Deger=null,$Mesaj=null){
	global $array;
	if($Mesaj!=null)
		$array['mesaj']=$Mesaj;
	if($Deger=="hata"){
		$array['hata']="hata";
		
		die(json_encode($array));
	}
	else{
		$array['tamam']="tamam";
		echo json_encode($array);	
	}
	
}
function musteri(){
	global $SessionEk;
	return $_SESSION[$SessionEk."kullanici_Id"];
}
function simdikiSayfa($Deger=false){
	if($Deger==true)
		return $_SERVER['REQUEST_URI'];
	else
		return $_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
}
function tarih(){
	return date("Y-m-d H:i:s");
}
function ipAdres(){
	return $_SERVER['REMOTE_ADDR'];
}
function tamam(){
	global $array;
	return $array['tamam']="tamam";
}

function kodUret($Deger=6,$Kod=null,$Baslangic=null){
	$karakterler = array();
	$sonuc="";
	if($Kod=="sayi")
		$karakterler = array_merge(range(0,9),range(0,9));
	elseif($Kod=="ozel"){
		$karakterler = array_merge(range(0,9),range('a','z'),range(0,9),range('A','Z'));
		array_push($karakterler, "_", "-");
	}
	else
		$karakterler = array_merge(range(0,9),range('a','z'),range(0,9),range('A','Z'));
	srand((float)microtime()*100000);
	shuffle($karakterler);
	for($i=0; $i<$Deger; $i++){
		$sonuc.=$karakterler[$i];
	}
	if($Kod=="sayi"){
		$bas=rand(1,9);
		if($Baslangic==null)
			$sonuc=$bas.substr($sonuc,1,$Deger);
		else
			$sonuc=$Baslangic.$sonuc;
	}
		return $sonuc;
	
}
function _dbSonucKontrol(&$Deger,$deger1=null,$Mesaj=null,$guvenlik=false){
	if($deger1==0){
		if(mysqli_num_rows($Deger)==0){
			if($guvenlik==true)
				ipIsle();
				sonuc('hata',$Mesaj);
		}
			
	}
	else if($deger1==1){
		if(mysqli_num_rows($Deger)==1){
			if($guvenlik==true)
				ipIsle();
			sonuc('hata',$Mesaj);
		}
			
	}
	
}
function dbSonucKontrol(&$Deger,$Mesaj=null,$Deger2=null){
	global $Veriler;
	if(empty($Mesaj))
		$Mesaj='Sonuç Bulunamadı!';
	if(mysqli_num_rows($Deger)==0)
		$Veriler="<div class=\"SonucBos\">".$Mesaj."</div>";
	if($Deger2==1)
		sonuc();
		else if($Deger2==0){
			sonuc();
			die();	
		}
}
function kategori($Deger){
	global $Baglan;
	$DB=mysqli_query($Baglan,"select id,kategori from kategoriler where id ='$Deger'") or DBHata(mysqli_error($Baglan));
	$Rs=mysqli_fetch_assoc($DB);
	return $Rs['kategori'];
}
function _kategoriId($Deger){
	_dbSorgu($DB,"select * from kategoriler where seoUrl='$Deger'");
	if(mysqli_num_rows($DB)==0)
		return NULL;
	else{
		$Rs=mysqli_fetch_assoc($DB);
		return $Rs['id'];
	}
}
function durum($Deger){
	if($Deger==1)
		return "Aktif";
	if($Deger==0)
		return "Pasif";
}

function formId($Deger){
	return '<input type="hidden" name="id" value="'.$Deger.'">';
}

function _dbSorgu(&$Deger,$Sorgu){
	global $Baglan;
	$Deger=mysqli_query($Baglan,$Sorgu) or DBHata(mysqli_error($Baglan));
}
function _dbSorgu2(&$Deger,$Sorgu){
	global $BaglanBlog;
	$Deger=mysqli_query($BaglanBlog,$Sorgu) or DBHata2(mysqli_error($BaglanBlog));
}
function seoUrl($Deger)
{
	$Deger = str_replace(array("\"","'"), NULL, $Deger);
	$bul = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
	$yap = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
	$sonuc = strtolower(str_replace($bul, $yap, $Deger));
	$sonuc = preg_replace("@[^A-Za-z0-9\-_]@i", ' ', $sonuc);
	$sonuc = trim(preg_replace('/\s+/',' ', $sonuc));
	$sonuc = str_replace(' ', '-', $sonuc);
	return $sonuc;
}

function _sepetEkle(&$Deger,$Baslik,$Tutar,$gorsel,$seoUrl,$Id=null,$Miktar=null){
	global $url;
	if($Miktar==null)
	$Deger.='<li><div style="background-image:url(\''.$gorsel.'\');"></div><div><font>'.$Baslik.'</font><font>'.$Tutar.'₺</font></div></li>';
	else
		$Deger.='<li>
		<div style="background-image:url(\''.$gorsel.'\');"></div>
		<div><a href="'.$url.$seoUrl.'_'.$Id.'.html">'.$Baslik.'</a></div>
		<div><font>'.$Tutar.'₺</font></div>
		<div><div><input type="text" name="miktar" value="'.$Miktar.'" urun="'.$seoUrl.'"><label><i class="fas fa-caret-up" onClick="sepetArtir(\''.$seoUrl.'\')"></i><i class="fas fa-caret-down" onClick="sepetAzalt(\''.$seoUrl.'\')"></i></label></div></div>
		<div><i class="fas fa-trash" onClick="sepettenKaldir(\''.$seoUrl.'\')"></i></div>
		</li>';
		//$Deger.='<li><div></div><div><font>'.$Baslik.'</font><font>'.$Tutar.'₺</font></div><div><input type="text" value="0"><i>></i><i><</i></div><i onclick="sepetUrunSil(\''.$Id.'\');">SİL</i></li>';
}

function _urunSepetSirala($Urun_,$Miktar_,&$saymm=null){
	global $say,$urun;
	if(empty($urun))
		$urun=$Urun_."=".$Miktar_;
	else
		$urun.=",".$Urun_."=".$Miktar_;
	if(isset($saymm))
		$saymm+=$Miktar_;
	else
	$say+=$Miktar_;
}

function _sepet($Deger=null){
	$saymm=0;
	$ToplamTutar=0;
	global $_COOKIE,$CookieEk,$Baglan,$_SESSION,$SessionEk;
	if (isset($_COOKIE[$CookieEk.'sepetId']) || isset($_SESSION[$SessionEk."kullanici_Id"])){
		if(isset($_SESSION[$SessionEk."kullanici_Id"])){
			$musteriId=$_SESSION[$SessionEk."kullanici_Id"];
			_dbSorgu($DbSepetKontrol,"select * from sepet where musteriId='".$musteriId."'");	
		}
		else{
			$SepetId=substr($Baglan->real_escape_string(strip_tags($_COOKIE[$CookieEk.'sepetId'])),0,100);
			_dbSorgu($DbSepetKontrol,"select * from sepet where sepetId='".$SepetId."'");	
		}

		
		if(mysqli_num_rows($DbSepetKontrol)>0){
			$RsSepet=mysqli_fetch_assoc($DbSepetKontrol);
			if(!empty($RsSepet['urun'])){
					$urun="";
					$Urunler=explode(",",$RsSepet['urun']);
					$urunlerKontrol;
					foreach($Urunler as $Urun_){
						$UrunIcerik=explode("=",$Urun_);
						_dbSorgu($DbUK,"select * from urunler where id='".$UrunIcerik[0]."'");
						if(mysqli_num_rows($DbUK)>0){
							$RsUK=mysqli_fetch_assoc($DbUK);
							if($RsUK['stok']>0){
								if($RsUK['stok']<$UrunIcerik[1]){
									$UrunIcerik[1]=$RsUK['stok'];
								}
								$ToplamTutar+=$RsUK['satisFiyati']*$UrunIcerik[1];
								_urunSepetSirala($UrunIcerik[0],$UrunIcerik[1],$saymm);
								if($Deger==1)
									_sepetEkle($veriler,$RsUK['baslik'],$RsUK['fiyat'],urunResim($RsUK['seoUrl'],$RsUK['id'],true),$RsUK['seoUrl'],$RsUK['id'],$UrunIcerik[1]);
								else
									_sepetEkle($veriler,$RsUK['baslik'],$RsUK['fiyat'],urunResim($RsUK['seoUrl'],$RsUK['id'],true),$RsUK['seoUrl'],$RsUK['id']);

								if(empty($urunlerKontrol))
									$urunlerKontrol=$UrunIcerik[0].'='.$UrunIcerik[1];
								else
								$urunlerKontrol.=','.$UrunIcerik[0].'='.$UrunIcerik[1];
							}
							
						}
					}
					if(empty($urunlerKontrol))
						_dbSorgu($DBSepetSil,"delete from sepet where sepetId='".$RsSepet['id']."'");
					else
						_dbSorgu($DBSepetGuncelle,"update sepet set urun='".$urunlerKontrol."' where id='".$RsSepet['id']."'");
				//if($Deger==1)
					//return '<ul>'.$veriler.'</ul>';
				//else{
					$sepetVeri = array($saymm,$ToplamTutar,$veriler);
					return $sepetVeri;
				//}
					//return $saymm;
					//return '<font>'.$saymm.'</font><ul>'.$veriler.'<a href="'.$url.'?sayfa=sepetim">Sepete Git</a></ul>';
			}
		}

	}
}

function fiyatBol($Deger){
	$fiyatlar=explode(",",$Deger);
	$fiyat=$fiyatlar[0].'<label>,'.$fiyatlar[1].'</label>';
	return $fiyat;
}

function urunResim($seoUrl,$Id,$durum=false,$boyut='mega'){
	_dbSorgu($Db,"select * from urun_resimler where urun='".$Id."' order by sira");
	$Rs=mysqli_fetch_assoc($Db);
	global $url;
	if($boyut!='mega' && $boyut!='default' && $boyut!='mini')
		$boyut='mega';
	if($durum==true)
		return $url.'images/'.$boyut.'/'.$Rs['resim'].".jpg";
	else
		echo $url.'images/'.$boyut.'/'.$Rs['resim'].".jpg";
}

// Kampanya oranı metni: Türkçede "%30", İngilizcede "30%". Kampanya yoksa boş döner.
function kampanyaOranMetni(){
	global $kampanyaOrani;
	$oran = isset($kampanyaOrani) ? (int)$kampanyaOrani : 0;
	if ($oran <= 0)
		return '';
	return (function_exists('dilEnMi') && dilEnMi()) ? $oran.'%' : '%'.$oran;
}

// Kitabın gösterilecek fiyatları.
// liste: taban fiyat (veritabanındaki liste fiyatı; yoksa satış fiyatı)
// satis: ödenecek fiyat. Kampanya varsa taban fiyattan kampanya oranı düşülür; kitabın kendi
//        satış fiyatı zaten daha düşükse o kullanılır (indirim üst üste binmez).
// indirimli: liste fiyatı üstü çizili gösterilmeli mi
function kitapFiyatlari($Rs){
	global $kampanyaOrani;
	$satis = isset($Rs['satisFiyati']) ? (float)$Rs['satisFiyati'] : 0;
	$liste = isset($Rs['fiyat']) ? (float)$Rs['fiyat'] : 0;
	$indirim = isset($Rs['indirimOrani']) ? (int)$Rs['indirimOrani'] : 0;
	if ($indirim > 0 && $indirim < 100 && $satis > 0 && $liste <= $satis)
		$liste = round($satis / (1 - $indirim / 100), 2);
	$taban = max($liste, $satis);
	$oran = isset($kampanyaOrani) ? (int)$kampanyaOrani : 0;
	if ($oran > 0 && $oran < 100 && $satis > 0) {
		$kampanyali = round($taban * (1 - $oran / 100), 2);
		if ($kampanyali < $satis)
			$satis = $kampanyali;
	}
	return array(
		'liste' => $taban,
		'satis' => $satis,
		'indirimli' => $satis > 0 && $taban > $satis,
	);
}

// YouTube adresinden 11 karakterlik video kimliğini çıkarır (watch?v=, youtu.be/, embed/, shorts/).
// Kanal adresi gibi video olmayan bağlantılarda boş döner.
function youtubeId($adres){
	$adres = trim((string)$adres);
	if ($adres !== '' && preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $adres, $eslesme))
		return $eslesme[1];
	return '';
}

// Nobel Kitap'a (satış sitesi) giden bütün düğmeler buradan çıkar: aynı renk, aynı simge, yeni sekme.
// $disLink boşsa Nobel Kitap'taki Nobel Çocuk sayfasına gider; başka bir mağazaya gidiyorsa yazısı "Satın Al" olur.
define('NOBEL_KITAP_ADRES', 'https://nobelkitap.com/nobel-yayin-grubu?yayin=nobel-cocuk');
function nobelKitapDugme($disLink = '', $satin = true, $ekSinif = ''){
	$disLink = trim((string)$disLink);
	if ($disLink === '' || $disLink === '#') $disLink = NOBEL_KITAP_ADRES;
	$yazi = !$satin ? 'store_visit' : (stripos($disLink, 'nobelkitap') !== false ? 'store_buy' : 'store_other');
	return '<a class="nc-dugme nc-dugme--magaza'.($ekSinif !== '' ? ' '.$ekSinif : '').'" href="'.htmlspecialchars($disLink, ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener"><i class="fas fa-shopping-bag" aria-hidden="true"></i> '._t($yazi).'</a>';
}

function kitapYoutubeIkon($video){
	$video = trim((string)$video);
	if ($video === '') {
		return '';
	}
	$href = htmlspecialchars($video, ENT_QUOTES, 'UTF-8');
	return '<a class="kitap-youtube-ikon" href="'.$href.'" target="_blank" rel="noopener noreferrer" title="YouTube\'da izle" aria-label="YouTube\'da izle" onclick="event.stopPropagation();"><i class="fab fa-youtube" aria-hidden="true"></i></a>';
}

function kategoriYolu($Id,$seoUrl=null){
	global $url;
	$deger=$Id;
	$kategori;
	$durum=true;
	if($seoUrl==null){
		while($durum==true){

			_dbSorgu($Db,"select * from kategoriler where id='".$deger."'");
			$Rs=mysqli_fetch_assoc($Db);
			//if(empty($kategori))
			//	$kategori="<a href=\"#\">Ana Sayfa</a> <font>></font> <a href=\"#\">".$Rs['kategori']."</a>";
			//else
				$kategori=" <font>></font> <a href=\"".$url.$Rs['seoUrl']."/\">".$Rs['kategori']."</a>".$kategori;
			if($Rs['ustKategori']==0)
				$durum=false;
			else
				$deger=$Rs['ustKategori'];

		}	
	}else{
		$kategori=" <font>></font> <a href=\"".$url.$seoUrl."/\">".$Id."</a>".$kategori;
	}
	
	echo "<a href=\"".$url."\">Ana Sayfa</a>".$kategori;
}
function _sayfaYolu($isim,$sayfaYolu,$anaSayfa=true){
	global $url;
	if($sayfaYolu!="#")
		$sayfaYolu=$url.$sayfaYolu;
	if($anaSayfa==true)
	echo "<a href=\"".$url."\">Ana Sayfa</a>";
	echo" <font>></font> <a href=\"".$sayfaYolu."\">".$isim."</a>";
}
function _formInputOlustur($type,$isim,$baslik,$zorunlu,$tabIndex,$sira=null,$value=null,$formGrup=null){
	$font="";
	$bol="";
	if($sira!=null){
		if($sira==2){
			$bol=' formGirdisi2';
		}
	}
	if($type=="select")
		$baslik="";
	if(!empty($formGrup))
		$grup=' formGrup="'.$formGrup.'"';
		
	if($zorunlu==true)
		$font='*';
	echo '<div class="formGirdisi'.$bol.'" formAd="'.$isim.'">
		<div class="inputBaslik"><font class="zorunlu">'.$font.'</font>'.$baslik.'</div>
		<div class="inputInput">';
	if($type=="textarea"){
		echo'<textarea name="'.$isim.'" zorunlu="'.$zorunlu.'" tabIndex="'.$tabIndex.'" forumInput="evet"'.$grup.'>'.$value.'</textarea>';
	}
	else if($type=="select"){
		echo'<select name="'.$isim.'" zorunlu="'.$zorunlu.'" tabIndex="'.$tabIndex.'" forumInput="evet"'.$grup.'>'.$value.'</select>';
		
	}
	else{
		echo'<input type="'.$type.'" name="'.$isim.'" zorunlu="'.$zorunlu.'" tabIndex="'.$tabIndex.'" value="'.$value.'" forumInput="evet"'.$grup.'  autocomplete="off">';
		
	}
		
	echo'</div>
	</div>';
}

function _degerKontrol($Deger,$Durum=NULL){
	if(empty($Deger)){
		if($Durum==NULL)
			return "''";
		else
			return $Durum;
	}
		else
			return "'".$Deger."'";
	
} 

function _selectSec($Deger1,$Deger2,$Deger3=false){
	if($Deger1==$Deger2){
		if($Deger3==false)
			return ' selected';
		else
			echo ' selected';
	}
		
}
function _marka($Id){
	global $url;
	_dbSorgu($DB,"select * from markalar where id ='".$Id."'");
	$Rs=mysqli_fetch_assoc($DB);
	echo '<a href="'.$url.$Rs['seoUrl'].'-urunleri/">'.$Rs['marka'].'</a>';
}
function _marka2($Id){
	_dbSorgu($DB,"select * from markalar where seoUrl ='".$Id."'");
	$Rs=mysqli_fetch_assoc($DB);
	return $Rs['id'];
}
function kategoriler($Id){
	global $anaSayfaKategoriler;
	_dbSorgu($Db,"select * from kategoriler where ustKategori='$Id' and durum='1'");
	if(mysqli_num_rows($Db)>0){
		while($Rs=mysqli_fetch_assoc($Db)){
			if(empty($anaSayfaKategoriler))
				$anaSayfaKategoriler="kategori='".$Rs['id']."'";
			else
				$anaSayfaKategoriler.= " or kategori='".$Rs['id']."'";
			kategoriler($Rs['id']);
		}
	}
}
function sehir($Deger){
	global $Baglan;
	_dbSorgu($DB,"select * from sehir where id ='$Deger'");
	$Rs=mysqli_fetch_assoc($DB);
	return $Rs['sehir'];
}
function ilce($Deger){
	global $Baglan;
	_dbSorgu($DB,"select * from ilceler where ilce_kodu ='$Deger'");
	$Rs=mysqli_fetch_assoc($DB);
	return $Rs['ilce'];
}
function kategoriFiltreListeSatiri($RsK, $kategoriSay, $seciliKategoriIdleri){
	$aktif = is_array($seciliKategoriIdleri) && in_array($RsK['id'], $seciliKategoriIdleri);
	$sinif = 'filtre-kategori-item'.($aktif ? ' filtre-kategori-secili' : '');
	$icon = $aktif ? 'fas fa-check-square' : 'far fa-square';
	$ad = htmlspecialchars($RsK['kategori'], ENT_QUOTES, 'UTF-8');
	$seo = htmlspecialchars($RsK['seoUrl'], ENT_QUOTES, 'UTF-8');
	return '<li class="'.$sinif.'" val="kategori" deger="'.$seo.'"><i class="'.$icon.'"></i>'.$ad.' ('.$kategoriSay.')</li>';
}
?>