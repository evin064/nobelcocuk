<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
if(isset($_GET['id'])){
    header("Content-length: ".filesize('dosyalar/illustrasyon-taahutname.pdf'));
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="illustrasyon-taahutname.pdf"');
    readfile('dosyalar/illustrasyon-taahutname.pdf');
}else{
    header("Content-length: ".filesize('dosyalar/taahhutname.jpg'));
    header('Content-Type: image/jpeg');
    header('Content-Disposition: attachment; filename="taahutname.jpg"');
    readfile('dosyalar/taahhutname.jpg');
}

?>