<?PHP

	$page = mysql_real_escape_string($_GET['page']);
	switch($page)
	{
		case '':
			$metasorgu = mysql_query(" SELECT * FROM meta WHERE id=1 ");
			$meta = mysql_fetch_array($metasorgu);
		break;
		
		case 'anasayfa':
			$metasorgu = mysql_query(" SELECT * FROM meta WHERE id=1 ");
			$meta = mysql_fetch_array($metasorgu);
		break;
		
		case 'kitap':
			$getid = mysql_real_escape_string($_GET['id']);
			$metasorgu = mysql_query(" SELECT * FROM urunler WHERE id = '$getid' ");
			$metasonuc = mysql_fetch_array($metasorgu);
			$meta['title'] = $metasonuc['urunadi'].' - Nobel Yaşam';
			$meta['keywords'] = $metasonuc['urunadi'];
		break;
		
		case 'kategori':
			$getid = mysql_real_escape_string($_GET['id']);
			if($getid=="")	$meta['title'] = 'Nobel Yaşam Kitapları - Nobel Yaşam';	
			else
			{
				if($getid=="soncikanlar")	$meta['title'] = 'Son Çıkan Kitaplar - Nobel Yaşam';
				else if($getid=="tavsiyeler")	$meta['title'] = 'Editörün Tavsiyesi Kitaplar - Nobel Yaşam';
				else
				{	
					$metasorgu = mysql_query(" SELECT * FROM kategoriler WHERE kategori_id = '$getid' ");
					$metasonuc = mysql_fetch_array($metasorgu);
					$meta['title'] = $metasonuc['kategori_adi'].' - For Dummies Türkiye';
				}
			}
		break;
		
		case 'kurumsal':
			$meta['title'] = "Kurumsal - Nobel Yaşam";
			$meta['keywords'] = "nobel yaşam, nobel yaşam kitapları, nobel kitap yazarları";
			$meta['description'] = "Nobel Yaşam";
		break;
		
		case 'iletisim':
			$meta['title'] = "İletişim - Nobel Yaşam";
			$meta['keywords'] = "nobel yaşam yayınları, nobel yaşam nerede, nobel yaşam iletişim, nobel yaşam adresi";
			$meta['description'] = "İletişim kanallarımız aracılığıyla telefon, e-posta ve sosyal medya üzerinden bizimle iletişim kurabilirsiniz.";
		break;
		
		case 'blog':
			$getid = mysql_real_escape_string($_GET['id']);
			if($getid != "")
			{
				$metasorgu = mysql_query(" SELECT * FROM duyurular WHERE id = '$getid' ");
				$metasonuc = mysql_fetch_array($metasorgu);
			}
			else
			{
				$metasorgu = mysql_query(" SELECT * FROM duyurular ORDER BY id DESC LIMIT 1 ");
				$metasonuc = mysql_fetch_array($metasorgu);
			}
			
			$meta['title'] = $metasonuc['baslik'].' - Nobel Yaşam';
			$meta['keywords'] = $metasonuc['etiketler'];
		break;
	}
?>