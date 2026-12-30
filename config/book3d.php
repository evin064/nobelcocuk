<?php
// Book3D: sitedeki bütün kitap kapaklarını üç boyutlu gösteren ortak bileşen.
// Görünüm templates/css/book3d.css, sırt rengi ve yedek görünüm js/book3d.js dosyasındadır.
// Kullanım: echo urunBook3D($Rs, $kapakUrl, $baslik);            (kartlar)
//           echo urunBook3D($Rs, $kapakUrl, $baslik, 'detay');   (kitap sayfası)
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

// Görünüm ayarları. Geometri her yerde aynıdır, yalnız bakış açısı ve boşluklar değişir.
// donus/egim: derece. perspektif: kitap genişliğinin katı (küçüldükçe güçlenir).
// goz: göz hizasının kitabın ortasından yüksekliği (kapak boyunun katı); üstteki sayfa kenarlarını gösterir.
// enBoy: sahnenin en fazla boyu (genişliğe oranı). bosluk: üst, sağ, alt, sol (genişliğin yüzdesi).
function book3dGorunumler(){
	return array(
		'kart' => array('donus' => 25, 'egim' => 11, 'perspektif' => 8, 'goz' => 0.45, 'enBoy' => 1.5, 'bosluk' => array(2, 1, 5, 4)),
		'detay' => array('donus' => 29, 'egim' => 12, 'perspektif' => 6.5, 'goz' => 0.45, 'enBoy' => 1.4, 'bosluk' => array(2, 1, 6, 5)),
	);
}

function book3dSade($metin){
	return mb_strtolower(strtr(trim((string)$metin), array('İ' => 'i', 'I' => 'i', 'ı' => 'i')), 'UTF-8');
}

// "Ciltli", "Sert Kapak" -> ciltli; "Ciltsiz", "Karton Kapak", "Amerikan Cilt" -> ciltsiz; tanınmazsa ''
function book3dCiltTuru($metin){
	$metin = book3dSade($metin);
	if (preg_match('/ciltsiz|karton|ince kapak|yumu[sş]ak|amerikan|tel ?diki[sş]|paperback|softcover/u', $metin)) return 'ciltsiz';
	if (preg_match('/ciltli|sert|mukavva|bez cilt|hardcover|hardback/u', $metin)) return 'ciltli';
	return '';
}

// "19,5x27,5", "19x24x1,2 cm", "195 x 275 mm" -> array(en, boy, kalınlık) cm; okunamazsa sıfırlar
function book3dOlculer($metin){
	$metin = preg_replace('/(\d)\s*[.,]\s*(\d)/u', '$1.$2', (string)$metin); // "21, 5x27, 5" -> "21.5x27.5"
	if (!preg_match('/(\d+(?:[.,]\d+)?)\s*(?:cm|mm)?\s*[x×*]\s*(\d+(?:[.,]\d+)?)\s*(?:(?:cm|mm)?\s*[x×*]\s*(\d+(?:[.,]\d+)?))?/iu', $metin, $m))
		return array(0, 0, 0);
	$olcu = array();
	for ($i = 1; $i <= 3; $i++)
		$olcu[] = isset($m[$i]) ? (float)$m[$i] : 0;
	if (max($olcu[0], $olcu[1]) > 60)
		foreach ($olcu as $i => $deger) $olcu[$i] = $deger / 10;
	return $olcu;
}

// Cilt türü, sayfa sayısı ve ebat urunler.ozellikler alanındaki "[özellikId=değer]" kayıtlarından gelir.
// Özellikler numarayla değil adıyla eşleştirilir (canlıda ozellikler.ozellik: "Kapak", "Sayfa Sayısı", "Ebatı").
function kitapFizikselBilgi($Rs){
	static $adlar = null;
	if ($adlar === null) {
		$adlar = array();
		_dbSorgu($DbAd, "select id,ozellik from ozellikler");
		while ($RsAd = mysqli_fetch_assoc($DbAd))
			$adlar[$RsAd['id']] = book3dSade($RsAd['ozellik']);
	}
	$bilgi = array('cilt' => '', 'sayfa' => 0, 'en' => 0, 'boy' => 0, 'kalinlik' => 0);
	preg_match_all('/\[(\d+)=([^\]]*)\]/u', isset($Rs['ozellikler']) ? (string)$Rs['ozellikler'] : '', $kayitlar, PREG_SET_ORDER);
	foreach ($kayitlar as $kayit) {
		$ad = isset($adlar[$kayit[1]]) ? $adlar[$kayit[1]] : '';
		if ($bilgi['cilt'] === '' && preg_match('/cilt|kapak/u', $ad))
			$bilgi['cilt'] = book3dCiltTuru($kayit[2]);
		elseif (!$bilgi['sayfa'] && preg_match('/sayfa/u', $ad) && preg_match('/\d+/', $kayit[2], $m))
			$bilgi['sayfa'] = (int)$m[0];
		elseif (!$bilgi['en'] && preg_match('/ebat|boyut|[oö]l[cç][uü]/u', $ad))
			list($bilgi['en'], $bilgi['boy'], $bilgi['kalinlik']) = book3dOlculer($kayit[2]);
	}
	// Özellik girilmemişse yalnız başlıktaki açık ibareye bakılır: "... (Ciltli)"
	if ($bilgi['cilt'] === '' && isset($Rs['baslik']) && preg_match('/ciltli|ciltsiz|sert kapak|karton kapak/u', book3dSade($Rs['baslik']), $m))
		$bilgi['cilt'] = book3dCiltTuru($m[0]);
	return $bilgi;
}

// Kitap kalınlığının kapak genişliğine oranı. Küçük kartlarda da seçilebilsin diye gerçek
// kalınlıktan biraz tok tutulur; sınırlar uç değerlerin kitabı kutuya çevirmesini önler.
function book3dKalinlikOrani($ciltli, $sayfa, $en, $kalinlik){
	$sayfa = $sayfa > 0 ? min($sayfa, 600) : 48;
	$en = $en > 0 ? max(12, min($en, 32)) : 21;
	$cm = ($ciltli ? 2.3 : 0.85) + $sayfa * 0.0075;
	if ($kalinlik > 0) $cm = max($cm, $kalinlik);
	return $ciltli ? max(0.1, min($cm / $en, 0.24)) : max(0.035, min($cm / $en, 0.17));
}

// Kapağın en/boy oranı dosyanın kendisinden okunur ki görsel ne kırpılsın ne esnesin.
function book3dKapakOrani($kapakUrl){
	global $url;
	static $oranlar = array();
	if (isset($oranlar[$kapakUrl])) return $oranlar[$kapakUrl];
	$yol = strpos($kapakUrl, $url) === 0 ? dirname(__DIR__).'/'.strtok(substr($kapakUrl, strlen($url)), '?') : '';
	$boyut = $yol !== '' && is_file($yol) ? @getimagesize($yol) : false;
	return $oranlar[$kapakUrl] = ($boyut && $boyut[0] > 0 && $boyut[1] > 0) ? $boyut[0] / $boyut[1] : 0;
}

// $secenek: cilt ('ciltli'|'ciltsiz'), sayfa, en, boy, kalinlik (cm), gorunum ('kart'|'detay' ya da ayar dizisi),
//           genislik (CSS genişliği, varsayılan 100%), lazy (varsayılan true)
function book3d($kapakUrl, $alt, $secenek = array()){
	$secenek += array('cilt' => 'ciltsiz', 'sayfa' => 0, 'en' => 0, 'boy' => 0, 'kalinlik' => 0, 'gorunum' => 'kart', 'genislik' => '', 'lazy' => true, 'duz' => false);
	$e = function($deger){ return htmlspecialchars((string)$deger, ENT_QUOTES, 'UTF-8'); };
	$img = '<img src="'.$e($kapakUrl).'" alt="'.$e($alt).'"'.($secenek['lazy'] ? ' loading="lazy"' : '').' decoding="async">';
	$oran = $secenek['duz'] ? 0 : book3dKapakOrani($kapakUrl);
	if ($oran <= 0) return $img; // kapak dosyası yoksa ya da ürün kitap değilse eski düz görünüm

	$gorunumler = book3dGorunumler();
	$g = is_array($secenek['gorunum']) ? $secenek['gorunum'] + $gorunumler['kart'] : $gorunumler[$secenek['gorunum'] === 'detay' ? 'detay' : 'kart'];
	$ciltli = $secenek['cilt'] === 'ciltli';

	// Uzunluklar kapak genişliği = 1 alınarak hesaplanır
	$boy = 1 / $oran;
	$kalinlik = book3dKalinlikOrani($ciltli, (int)$secenek['sayfa'], (float)$secenek['en'], (float)$secenek['kalinlik']);
	$bombe = $ciltli ? $kalinlik * 0.16 : 0;

	// Köşeler CSS'teki dönüşümle (rotateX(-egim) rotateY(donus), perspective) aynı biçimde izdüşürülür.
	// Böylece kitap sahneye tam sığar, komşu karta taşmaz ve yer önceden ayrıldığı için sayfa kaymaz.
	$a = deg2rad($g['donus']); $b = deg2rad($g['egim']);
	$goz = -$g['goz'] * $boy;
	$xs = array(); $ys = array();
	foreach (array(-0.5 - $bombe, 0.5) as $x) foreach (array(-$boy / 2, $boy / 2) as $y) foreach (array(-$kalinlik / 2, $kalinlik / 2) as $z) {
		$x1 = $x * cos($a) + $z * sin($a);
		$z1 = $z * cos($a) - $x * sin($a);
		$olcek = $g['perspektif'] / ($g['perspektif'] - ($z1 * cos($b) - $y * sin($b)));
		$xs[] = $x1 * $olcek;
		$ys[] = ($y * cos($b) + $z1 * sin($b) - $goz) * $olcek + $goz;
	}
	list($ust, $sag, $alt_, $sol) = $g['bosluk'];
	$gen = max($xs) - min($xs); $yuk = max($ys) - min($ys);
	$w = min((100 - $sol - $sag) / $gen, ($g['enBoy'] * 100 - $ust - $alt_) / $yuk);
	$sahneBoy = $yuk * $w + $ust + $alt_;
	$cx = $sol + (100 - $sol - $sag - $gen * $w) / 2 - min($xs) * $w;
	$cy = $ust - min($ys) * $w;

	$stil = '';
	foreach (array('w' => $w, 'h' => $boy * $w, 'd' => $kalinlik * $w, 'x' => $cx, 'y' => $cy, 'g' => $cy + $goz * $w, 'p' => $g['perspektif'] * $w) as $ad => $deger)
		$stil .= '--b3-'.$ad.':'.number_format($deger, 3, '.', '').'cqw;';
	$stil .= '--b3-oran:'.number_format(100 / $sahneBoy, 4, '.', '').';--b3-donus:'.(float)$g['donus'].'deg;--b3-egim:'.(float)$g['egim'].'deg;';
	if ($secenek['genislik'] !== '') $stil .= 'width:'.$secenek['genislik'].';';

	// Yüzeyler: ön kapak, sırt, üst kenarlar, sayfa bloğu ve yerdeki gölge.
	// Arka kapağın dışı ve ağız kenarı bu açıdan hiç görünmediği için üretilmez.
	$yuzler = $ciltli
		? array('golge', 'ic', 'arka-ic', 'sayfa', 'arka-kenar', 'sirt-tepe', 'on-kenar', 'sirt b3-sirt--1', 'sirt b3-sirt--2', 'sirt b3-sirt--3')
		: array('golge', 'ic', 'sayfa', 'sirt');
	$html = '';
	foreach ($yuzler as $yuz) $html .= '<i class="b3-'.$yuz.'"></i>';
	return '<span class="book3d book3d--'.($ciltli ? 'ciltli' : 'ciltsiz').'" style="'.$e($stil).'"><span class="book3d__sahne"><span class="book3d__govde">'
		.$html.'<span class="book3d__on">'.$img.'</span></span></span></span>';
}

// Veritabanındaki ürün satırından Book3D üretir
function urunBook3D($Rs, $kapakUrl, $alt, $gorunum = 'kart', $lazy = true){
	$secenek = kitapFizikselBilgi($Rs);
	if ($secenek['cilt'] === '') $secenek['cilt'] = 'ciltsiz'; // cilt bilgisi yoksa sert kapak iddia edilmez
	$secenek['gorunum'] = $gorunum;
	$secenek['lazy'] = $lazy;
	// Setlerin görseli tek bir kapak değil, birden çok kitabın kolajıdır
	$secenek['duz'] = isset($Rs['baslik']) && preg_match('/\bset(i|leri)?\b/u', book3dSade($Rs['baslik'])) === 1;
	return book3d($kapakUrl, $alt, $secenek);
}
