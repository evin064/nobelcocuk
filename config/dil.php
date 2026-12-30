<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

$dilIzinli = array('tr', 'en');
$lang = isset($defaultLang) ? $defaultLang : 'tr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $dilIzinli, true)) {
	$lang = $_GET['lang'];
	setcookie($CookieEk . 'lang', $lang, time() + 86400 * 365, '/');
	$_SESSION[$SessionEk . 'lang'] = $lang;

	$istek = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$ayr = parse_url($istek);
	$path = isset($ayr['path']) ? $ayr['path'] : '/';
	$sorgu = array();
	if (!empty($ayr['query'])) {
		parse_str($ayr['query'], $sorgu);
	}
	unset($sorgu['lang']);
	$hedef = $path;
	if (!empty($sorgu)) {
		$hedef .= '?' . http_build_query($sorgu);
	}
	header('Location: ' . $hedef, true, 302);
	exit;
}

if (isset($_COOKIE[$CookieEk . 'lang']) && in_array($_COOKIE[$CookieEk . 'lang'], $dilIzinli, true)) {
	$lang = $_COOKIE[$CookieEk . 'lang'];
} elseif (isset($_SESSION[$SessionEk . 'lang']) && in_array($_SESSION[$SessionEk . 'lang'], $dilIzinli, true)) {
	$lang = $_SESSION[$SessionEk . 'lang'];
}

$langDosya = __DIR__ . '/../lang/' . $lang . '.php';
if (!is_file($langDosya)) {
	$lang = 'tr';
	$langDosya = __DIR__ . '/../lang/tr.php';
}
$LANG = include $langDosya;
if (!is_array($LANG)) {
	$LANG = array();
}

$htmlLang = ($lang === 'en') ? 'en' : 'tr-TR';
$htmlContentLang = $lang;

function _t($anahtar, $varsayilan = '') {
	global $LANG;
	if (isset($LANG[$anahtar])) {
		return $LANG[$anahtar];
	}
	return $varsayilan !== '' ? $varsayilan : $anahtar;
}

function dilEnMi() {
	global $lang;
	return $lang === 'en';
}

function urunBaslik($satir) {
	if (dilEnMi() && !empty($satir['rights_baslik'])) {
		return $satir['rights_baslik'];
	}
	return isset($satir['baslik']) ? $satir['baslik'] : '';
}

function urunAciklamaIcerik($satir) {
	if (dilEnMi() && !empty($satir['rights_aciklama'])) {
		return $satir['rights_aciklama'];
	}
	return isset($satir['aciklama']) ? $satir['aciklama'] : '';
}

function ozellikEtiket($turkceAd) {
	if (!dilEnMi()) {
		return $turkceAd;
	}
	$anahtar = 'oz_' . preg_replace('/[^a-z0-9]+/i', '_', strtolower(trim($turkceAd)));
	$anahtar = trim($anahtar, '_');
	$ceviri = _t($anahtar, '');
	if ($ceviri !== '' && $ceviri !== $anahtar) {
		return $ceviri;
	}
	return $turkceAd;
}

function urunListeAlanlari() {
	return 'urunler.id,urunler.seoUrl,urunler.baslik,urunler.rights_baslik,urunler.video,urunler.satisFiyati,urunler.fiyat,urunler.indirimOrani,urunler.ozellikler,olculer.yuzde';
}

function dilSwitchUrl($kod) {
	$dilIzinli = array('tr', 'en');
	if (!in_array($kod, $dilIzinli, true)) {
		$kod = 'tr';
	}
	$istek = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$ayr = parse_url($istek);
	$path = isset($ayr['path']) ? $ayr['path'] : '/';
	$sorgu = array();
	if (!empty($ayr['query'])) {
		parse_str($ayr['query'], $sorgu);
	}
	$sorgu['lang'] = $kod;
	return $path . '?' . http_build_query($sorgu);
}

function dilSeciciHtml() {
	global $lang;
	$trClass = ($lang === 'tr') ? ' is-active' : '';
	$enClass = ($lang === 'en') ? ' is-active' : '';
	return '<div class="dilSecici" role="group" aria-label="' . htmlspecialchars(_t('lang_aria'), ENT_QUOTES, 'UTF-8') . '">'
		. '<a href="' . htmlspecialchars(dilSwitchUrl('tr'), ENT_QUOTES, 'UTF-8') . '" class="dilSecici__btn' . $trClass . '" hreflang="tr">TR</a>'
		. '<a href="' . htmlspecialchars(dilSwitchUrl('en'), ENT_QUOTES, 'UTF-8') . '" class="dilSecici__btn' . $enClass . '" hreflang="en">EN</a>'
		. '</div>';
}