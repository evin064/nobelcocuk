<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Fiyat Güncelle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=urunler">Ürünler</a></li>
		<li class="active">Fiyat Güncelle</li>
      </ol>
    </section>

  
  <!-- Fiyat Log -->
  <section class="content">
      <div class="row">
		<div class="col-md-12">
			<div class="box">
				<div class="box-body">
				<?PHP
					function urlbaglan($url)
					{ 
						$site = NULL; 
						if(@function_exists('curl_init'))
						{  
							$cookie = tempnam ("/tmp", "CURLCOOKIE");  
							$ch = curl_init();  
							curl_setopt($ch, CURLOPT_URL, $url);  
							curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; CrawlBot/1.0.0)');  
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  
							curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);  
							curl_setopt($ch, CURLOPT_HEADER, true);  
							curl_setopt($ch, CURLOPT_CONNECTTIMEOUT     , 5);  
							curl_setopt($ch, CURLOPT_TIMEOUT, 5);  
							curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);  
							curl_setopt($ch, CURLOPT_ENCODING, "");  
							curl_setopt($ch, CURLOPT_AUTOREFERER, true);  
							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
							curl_setopt($ch, CURLOPT_MAXREDIRS, 15);                 
							$site = curl_exec($ch);  
							curl_close($ch);  
							} else {    
							$site = file_get_contents($url);  
						}  
						return $site;  
					}  
 
					$urun_query = mysql_query(" SELECT id,listefiyati,urunadi,fiyat,url FROM urunler ");
					while($urun = mysql_fetch_array($urun_query))
					{
						$count++;
						$url = $urun['url'];	$id = $urun['id'];
						$site = urlbaglan($url);
						preg_match_all('@<span class="nobel_i_lfiyat">(.*?)<span>@si',$site,$vd1);
						preg_match_all('@<span class="nobel_i_ifiyat" itemprop="price">(.*?)<span itemprop="priceCurrency" content="TRY">@si',$site,$vd2);
						$lf = strip_tags($vd1[0][0]);	$sf = strip_tags($vd2[0][0]);
						
						mysql_query(" UPDATE urunler SET listefiyati='$lf', fiyat='$sf' WHERE id = '$id' ");
						
						
						echo "<b>".$count.") ".$urun['urunadi']."</b><br>";
						echo "<font color='red'>Eski Liste Fiyatı: ".$urun['listefiyati']."</font> &nbsp; <font color='green'>Yeni Liste Fiyatı: ".$lf."</font><br>";
						echo "<font color='red'>Eski Satış Fiyatı: ".$urun['fiyat']."</font> &nbsp; <font color='green'>Yeni Satış Fiyatı: ".$sf."</font>";
						echo "<hr>";
					}
					echo '<b><font color="red">'.$count.' ÜRÜNÜN FİYATI GÜNCELLENDİ! </font></b>';
				?>
				</div>
			</div>
		</div>
      </div>
    </section>
