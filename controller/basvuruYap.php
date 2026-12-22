<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
post('adsoyad');
post('adres');
post('telefon');
post('mail');
post('yayinDurumu');
post('fikir');
post('tema');
post('diger');
post('oyku');
post('gkod');
post('ozet');
post('yasGrubu');

$adsoyad = trim($adsoyad);
$adres = trim($adres);
$telefon = trim($telefon);
$mail = trim($mail);
$yayinDurumu = trim($yayinDurumu);
$fikir = trim($fikir);
$tema = trim($tema);
$diger = trim($diger);
$oyku = trim($oyku);
$gkod = trim($gkod);
$ozet = trim($ozet);
$yasGrubu = trim($yasGrubu);

_dbSorgu($DBKolon,"SHOW COLUMNS FROM basvuru LIKE 'eser_dosya'");
if(mysqli_num_rows($DBKolon)==0){
    _dbSorgu($DBAlter,"ALTER TABLE basvuru ADD eser_dosya VARCHAR(255) NULL DEFAULT NULL, ADD eser_dosya_adi VARCHAR(255) NULL DEFAULT NULL");
}

_dbSorgu($DBKolonYas,"SHOW COLUMNS FROM basvuru LIKE 'yas_grubu'");
if(mysqli_num_rows($DBKolonYas)==0){
    _dbSorgu($DBAlterYas,"ALTER TABLE basvuru ADD yas_grubu VARCHAR(255) NULL DEFAULT NULL");
}

$Kontrol = array(
    GuvenlikKontrol($mail, "mail", true, "", "", "E-Posta"),
    GuvenlikKontrol($adsoyad, "metin", true, "5", "0", "Ad Soyad"),
    GuvenlikKontrol($adres, "metin", true, "11", "0", "Adres"),
    GuvenlikKontrol($telefon, "metin", true, "10", "15", "Telefon"),
    GuvenlikKontrol($gkod, "sifre", true, "6", "6", "Güvenlik Kodu"),
    GuvenlikKontrol($yayinDurumu, "metin", true, "2", "0", "Yayın Durumu"),
    GuvenlikKontrol($ozet, "metin", true, "50", "0", "Dosyanın Özeti"),
    GuvenlikKontrol($fikir, "metin", true, "30", "0", "Çalışmanızın Temel Fikri"),
    GuvenlikKontrol($yasGrubu, "metin", true, "2", "0", "Çalışmanın hitap ettiği yaş grubu"),
    GuvenlikKontrol($tema, "metin", true, "10", "0", "Öykü listesi ve tema"),
    GuvenlikKontrol($diger, "metin", true, "5", "0", "Diğer özellikler"),
    GuvenlikKontrol($oyku, "metin", true, "30", "0", "Kısa yaşam öyküsü")
    );
    hataKontrol($Kontrol);

    if(!isset($_FILES['eser']) || $_FILES['eser']['error']===UPLOAD_ERR_NO_FILE){
        sonuc('hata','Lütfen eser dosyanızı yükleyiniz.');
    }

    $dosyaHata = $_FILES['eser']['error'];
    if($dosyaHata!==UPLOAD_ERR_OK){
        if($dosyaHata===UPLOAD_ERR_INI_SIZE || $dosyaHata===UPLOAD_ERR_FORM_SIZE){
            sonuc('hata','Dosya boyutu çok büyük. En fazla 100 MB yükleyebilirsiniz.');
        }
        sonuc('hata','Dosya yüklenirken bir hata oluştu. Lütfen tekrar deneyiniz.');
    }

    $maxBoyut = 100 * 1024 * 1024;
    if($_FILES['eser']['size'] > $maxBoyut){
        sonuc('hata','Dosya boyutu çok büyük. En fazla 100 MB yükleyebilirsiniz.');
    }

    $izinliUzantilar = array('doc','docx','pdf','txt','rtf');
    $orijinalAd = basename($_FILES['eser']['name']);
    $uzanti = strtolower(pathinfo($orijinalAd, PATHINFO_EXTENSION));

    if(!in_array($uzanti, $izinliUzantilar)){
        sonuc('hata','Geçersiz dosya türü. Word, PDF veya TXT dosyası yükleyiniz.');
    }

    $klasor = __DIR__ . '/../dosyalar/basvurular/';
    if(!is_dir($klasor)){
        mkdir($klasor, 0755, true);
    }

    $dosyaAdi = uniqid('eser_', true) . '.' . $uzanti;
    $hedef = $klasor . $dosyaAdi;

    if(!move_uploaded_file($_FILES['eser']['tmp_name'], $hedef)){
        sonuc('hata','Dosya kaydedilemedi. Lütfen tekrar deneyiniz.');
    }

    $eser_dosya = $Baglan->real_escape_string($dosyaAdi);
    $eser_dosya_adi = $Baglan->real_escape_string($orijinalAd);

    $fikir  = nl2br($fikir);
    $tema   = nl2br($tema);
    $diger  = nl2br($diger);
    $oyku   = nl2br($oyku);
    $ozet   = nl2br($ozet);
    $adres   = nl2br($adres);
    $yasGrubu = $Baglan->real_escape_string($yasGrubu);
    if(!isset($_SESSION[$SessionEk.'_guvenlikKodu'])){
        @unlink($hedef);
        sonuc('hata','Güvenlik kodu boş olamaz');
    }
    if(empty($_SESSION[$SessionEk.'_guvenlikKodu'])){
        @unlink($hedef);
        sonuc('hata','Güvenlik kodu boş olamaz');
    }
                        
    if (strlen($_SESSION[$SessionEk.'_guvenlikKodu'])!=6 || strlen($gkod)!=6){
        @unlink($hedef);
        sonuc('hata','Güvenlik kodu geçersiz');
    }
                    
    if($gkod!=$_SESSION[$SessionEk.'_guvenlikKodu']){
            @unlink($hedef);
            sonuc('hata','Güvenlik kodunu hatalı girdiniz');
    }
    unset($_SESSION[$SessionEk.'_guvenlikKodu']);

    _dbSorgu($Kaydet,"INSERT into basvuru (adsoyad,
    adres,
    telefon,
    mail,
    yayinDurumu,
    fikir,
    yas_grubu,
    tema,
    diger,
    oyku,
    ozet,
    eser,
    eser_dosya,
    eser_dosya_adi,
    tarih,
    ip,
    tarayici,
    okundu) VALUES ('".$adsoyad."',
    '".$adres."',
    '".$telefon."',
    '".$mail."',
    '".$yayinDurumu."',
    '".$fikir."',
    '".$yasGrubu."',
    '".$tema."',
    '".$diger."',
    '".$oyku."',
    '".$ozet."',
    '',
    '".$eser_dosya."',
    '".$eser_dosya_adi."',
    '".tarih()."',
    '".ipAdres()."',
    '".tarayiciBul()."',
    '1')");

    //mailGonder('sema@nobelyayin.com','Yeni Başvuru var','Yeni bir başvuru geldi. Görüntülemek için panel.nobelcocuk.com sayfasını ziyaret edin.');
sonuc();
?>
