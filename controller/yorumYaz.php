<?php
// Blog yorumu kaydet: güvenlik kodu + gizli tuzak alanı ile korunur.
// "durum" sütunu varsa yorum onay bekleyen (2) olarak kaydedilir; yayınlamak için durum 1 yapılır.
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

$blogId = isset($_POST['blogId']) ? (int)$_POST['blogId'] : 0;
$isim = isset($_POST['isim']) ? trim(strip_tags((string)$_POST['isim'])) : '';
$yorum = isset($_POST['yorum']) ? trim(strip_tags((string)$_POST['yorum'])) : '';
$gkod = isset($_POST['gkod']) ? trim((string)$_POST['gkod']) : '';
$tuzak = isset($_POST['web']) ? trim((string)$_POST['web']) : '';

// Botların doldurduğu gizli alan doluysa sessizce reddet
if ($tuzak !== '')
	sonuc('hata', _t('comment_error'));

if ($blogId <= 0 || mb_strlen($isim, 'UTF-8') < 2 || mb_strlen($yorum, 'UTF-8') < 3)
	sonuc('hata', _t('comment_fill'));
if (mb_strlen($isim, 'UTF-8') > 60 || mb_strlen($yorum, 'UTF-8') > 1000)
	sonuc('hata', _t('comment_too_long'));

// Güvenlik kodu (başvuru formundakiyle aynı mantık)
$oturumKodu = isset($_SESSION[$SessionEk.'_guvenlikKodu']) ? (string)$_SESSION[$SessionEk.'_guvenlikKodu'] : '';
if (strlen($oturumKodu) != 6 || strlen($gkod) != 6 || $gkod !== $oturumKodu)
	sonuc('hata', _t('comment_code_wrong'));
unset($_SESSION[$SessionEk.'_guvenlikKodu']);

// Yazı var ve yayında mı?
_dbSorgu2($DBYaziKontrol, "select id from blog_yazilar where durum='1' and id='".$blogId."'");
if (mysqli_num_rows($DBYaziKontrol) == 0)
	sonuc('hata', _t('comment_error'));

_dbSorgu2($DBYorumSutun, "SHOW COLUMNS FROM blog_yorumlar LIKE 'durum'");
$durumVar = mysqli_num_rows($DBYorumSutun) > 0;

$sorgu = $durumVar
	? "INSERT INTO blog_yorumlar (blogId, isim, yorum, durum) VALUES (?, ?, ?, 2)"
	: "INSERT INTO blog_yorumlar (blogId, isim, yorum) VALUES (?, ?, ?)";
$kayit = $BaglanBlog->prepare($sorgu);
if (!$kayit)
	sonuc('hata', _t('comment_error'));
$kayit->bind_param('iss', $blogId, $isim, $yorum);
if (!$kayit->execute())
	sonuc('hata', _t('comment_error'));

sonuc(null, $durumVar ? _t('comment_received') : _t('comment_published'));
?>
