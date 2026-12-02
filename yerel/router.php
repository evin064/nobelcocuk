<?php
// Sadece yerel geliştirme içindir: php -S localhost:8080 yerel/router.php
// Canlı sunucuda (IIS) bu işi web.config yapar.

$kok = dirname(__DIR__);
$yol = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$dosya = $kok . str_replace('/', DIRECTORY_SEPARATOR, $yol);

if ($yol !== '/' && is_file($dosya)) {
	if (strtolower(pathinfo($dosya, PATHINFO_EXTENSION)) !== 'php')
		return false;
	chdir(dirname($dosya));
	require $dosya;
	return true;
}

$kurallar = array(
	'#^/guvenlikKodu\.jpg$#' => array('islem' => 'guvenlikKodu'),
	'#^/([0-9a-zA-Z_-]+)-urunleri/$#' => array('sayfa' => 'kategori', 'id' => 'en-yeniler', 'seoUrl' => 1),
	'#^/rights-([0-9]+)/$#' => array('sayfa' => 'rightsId', 'id' => 1),
	'#^/([0-9a-zA-Z_-]+)-icerikli-urunler/$#' => array('sayfa' => 'bul', 'bul' => 1),
	'#^/blog/([0-9a-zA-Z_-]+)\.html$#' => array('sayfa' => 'blogYazi', 'yazi' => 1),
	'#^/iletisim/#' => array('sayfa' => 'iletisim'),
	'#^/blog/#' => array('sayfa' => 'blog'),
	'#^/basvuru/#' => array('sayfa' => 'basvuru'),
	'#^/kitaplar/$#' => array('sayfa' => 'kategori'),
	'#^/rights/$#' => array('sayfa' => 'rights'),
	'#^/yazarlar/#' => array('sayfa' => 'yazarlar'),
	'#^/yazar/([0-9a-zA-Z_-]+)/$#' => array('sayfa' => 'yazar', 'id' => 1),
	'#^/kurumsal/#' => array('sayfa' => 'kurumsal'),
	'#^/gizlilik-politikasi/#' => array('sayfa' => 'gizlilik-politikasi'),
	'#^/hakkimizda/#' => array('sayfa' => 'hakkimizda'),
	'#^/yarisma/#' => array('sayfa' => 'yarisma'),
	'#^/illustrasyon-yarisma-sonuclari/#' => array('sayfa' => 'illustrasyon-yarisma-sonuclari'),
	'#^/illustrasyon-yarismasi/#' => array('sayfa' => 'illustrasyon-yarismasi'),
	'#^/hikaye-yarismasi/#' => array('sayfa' => 'hikaye-yarismasi'),
	'#^/kategoriler/$#' => array('sayfa' => 'kategoriler'),
	'#^/basvuru-yap/$#' => array('sayfa' => 'basvuru-yap'),
	'#^/([0-9a-zA-Z_-]+)/$#' => array('sayfa' => 'kategori', 'id' => 1),
	'#^/([0-9a-zA-Z_-]+)_([0-9]+)\.html$#' => array('sayfa' => 'urun', 'seoUrl' => 1, 'id' => 2),
	'#^/s/([0-9a-zA-Z_-]+)$#' => array('sayfa' => 'ses', 's' => 1),
	'#^/([0-9a-zA-Z_-]+)\.html$#' => array('sayfa' => 'urun', 'seoUrl' => 1),
);

foreach ($kurallar as $desen => $parametreler) {
	if (preg_match($desen, $yol, $m)) {
		foreach ($parametreler as $anahtar => $deger)
			$_GET[$anahtar] = is_int($deger) ? $m[$deger] : $deger;
		break;
	}
}

chdir($kok);
require $kok . '/index.php';
