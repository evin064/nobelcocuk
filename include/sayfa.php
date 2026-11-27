<?php
//Sayfa İçerikleri
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
if(isset($_SESSION['siparisOlustur']) && $sayfa!="girisYap"){
	unset($_SESSION['siparisOlustur']);
}
echo'<div class="Icerik">';
if(empty($sayfa))
	$sayfa="index";

$Sayfalar = array('index',
				  'urunler',
				 'urun',
				 'kategori',
				 'kategoriler',
				 'bul',
				 'iletisim',
				 'hakkimizda',
				 'gizlilik-politikasi',
				 'garanti-sartlari',
				 'iade-sartlari',
				 'blogYazi',
				 'basvuru',
				 'ses',
				 'yazarlar',
				 'yazar',
				 'basvuru-yap',
				'blog',
			'yarisma',
			'hikaye-yarismasi',
			'illustrasyon-yarismasi',
			'illustrasyon-yarisma-sonuclari',
		'kurumsal',
	'rights',
'rightsId',
'degerlendirme',
'yarisma-sonuclari',
'yarisma-basvuru');
$sayfaVarYokDurum=false;
foreach($Sayfalar as $veri){
	if($sayfa==$veri)
		$sayfaVarYokDurum=true;
}
if($sayfaVarYokDurum==true){
	if(file_exists('view/'.$sayfa.'.php'))
		include('view/'.$sayfa.'.php');
	else
		include('view/404.php');	
}	
else
	include('view/404.php');
echo'</div>';
?>