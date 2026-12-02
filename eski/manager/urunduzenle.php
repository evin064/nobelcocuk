<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	$getid = $_GET['id'];
	$urun_result = mysql_fetch_array(mysql_query(" SELECT * FROM urunler WHERE id = '$getid' "));
?>
    
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Ürün Düzenle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=urunler">Ürünler</a></li>
		<li class="active">Yeni Ürün</li>
      </ol>
    </section>

    <!-- Ürünü Düzenle -->
    <section class="content">
	<form method="POST" enctype="multipart/form-data"> 
	
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Ürün Bilgileri</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
        </div>

        <div class="box-body">
		
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Ürün Adı</label>
                  <input type="text" name="urunadi" class="form-control" value="<?PHP echo $urun_result['urunadi']; ?>">
              </div>
			  
			  <div class="form-group">
                <label>Kategori</label>
                <select class="form-control select2" name="kategori" style="width: 100%;">
                  <?PHP
					$kat_query =	mysql_query(" SELECT * FROM kategoriler ");
					while($kat = mysql_fetch_array($kat_query))
					{
						if($urun_result['kategori'] == $kat['kategori_id'])	$selectedkat = "selected"; else $selectedkat = "";
						echo('<option value="'.$kat['kategori_id'].'" '.$selectedkat.'>'.$kat['kategori_adi'].'</option>');
					}
				  ?>
                </select>
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Yazar</label>
                  <input type="text" name="yazar" class="form-control" value="<?PHP echo $urun_result['yazar']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Editör</label>
                  <input type="text" name="ilkeditor" class="form-control" value="<?PHP echo $urun_result['ilkeditor']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Çeviren</label>
                  <input type="text" name="ceviren" class="form-control" value="<?PHP echo $urun_result['ceviren']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Çeviri Editörü</label>
                  <input type="text" name="editor" class="form-control" value="<?PHP echo $urun_result['editor']; ?>">
              </div>

			  <div class="form-group">
                <label>Ürün Durumu</label>
                <select class="form-control select2" name="durumaa" style="width: 100%;">
				  <option value="0" <?PHP if($urun_result['durumu']==0) echo "selected";  ?>>Seçilmemiş</option>
                  <option value="1" <?PHP if($urun_result['durumu']==1) echo "selected";  ?>>Yeni Ürün</option>
                  <option value="2" <?PHP if($urun_result['durumu']==2) echo "selected";  ?>>Yakında</option>
                  <option value="3" <?PHP if($urun_result['durumu']==3) echo "selected";  ?>>Tükendi</option>
                  <option value="4" <?PHP if($urun_result['durumu']==4) echo "selected";  ?>>Editörün Seçimi</option>
                </select>
              </div>
			  <div class="form-group">
                <label>Vitrinde Göster (Son Çıkanlar)</label>
                <select class="form-control select2" name="vitrin" style="width: 100%;">
                  <option value="1" <?PHP if($urun_result['vitrin']==1) echo "selected";  ?>>Evet</option>
                  <option value="0" <?PHP if($urun_result['vitrin']==0) echo "selected";  ?>>Hayır</option>
                </select>
              </div>
			  
			  <div class="form-group">
                <label>Stok Durumu</label>
                <select class="form-control select2" name="stok" style="width: 100%;">
                  <option value="1" <?PHP if($urun_result['stok']==1) echo "selected";  ?>>Var</option>
                  <option value="0" <?PHP if($urun_result['stok']==0) echo "selected";  ?>>Yok</option>
                </select>
              </div>

            </div>

            <div class="col-md-6">
              
			  <div class="form-group">
                <label for="exampleInputEmail1">ISBN</label>
                  <input type="text" name="isbn" class="form-control" value="<?PHP echo $urun_result['isbn']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Liste Fiyatı</label>
                  <input type="text" name="listefiyati" class="form-control" value="<?PHP echo $urun_result['listefiyati']; ?>">
              </div>

              <div class="form-group">
                <label for="exampleInputEmail1">Fiyat</label>
                  <input type="text" name="fiyat" class="form-control" value="<?PHP echo $urun_result['fiyat']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Sayfa Sayısı</label>
                  <input type="text" name="sayfasayisi" class="form-control" value="<?PHP echo $urun_result['sayfasayisi']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Ebat</label>
                  <input type="text" name="ebat" class="form-control" value="<?PHP echo $urun_result['ebat']; ?>">
              </div>

              <div class="form-group">
                <label for="exampleInputEmail1">Basım Yılı</label>
                  <input type="text" name="basimyili" class="form-control" value="<?PHP echo $urun_result['basimyili']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Baskı Sayısı</label>
                  <input type="text" name="baskisayisi" class="form-control" value="<?PHP echo $urun_result['baskisayisi']; ?>">
              </div>
			  
			  <div class="form-group">
                <label for="exampleInputEmail1">Satın Al URL</label>
                  <input type="text" name="url" class="form-control" value="<?PHP echo $urun_result['url']; ?>">
              </div>

            </div>
			 <div class="col-md-12">
              <div class="form-group">
                <label for="exampleInputEmail1">Açıklama</label>
                  <textarea id="editor1" name="aciklama" rows="10"  class="form-control" ><?PHP echo $urun_result['aciklama']; ?></textarea>
              </div>

            </div>
          </div>
		  
		  <div class="form-group">
                <label for="exampleInputFile">Önceden Yüklenmiş Görsel</label>
                <p><img src="../img/urunler/<?php echo $urun_result['gorsel']; ?>" width="100" ></p>
                <p class="help-block">Önceden yüklenmiş görseli değiştirmek isterseniz aşağıdaki yükleme alanından yeni bir görsel yükleyin.
					<br>Görsel aynı kalacaksa, aşağıdaki alana müdahele etmeden 'Değişiklikleri Kaydet' butonuna tıklayın.</p>
          </div>
		  
		  <div class="form-group">
                  <label for="exampleInputFile">Görsel Yükleme</label>
				  <input type="file" name="gorsel" class="form-control">
                </div>

        </div>
		
		
		<?PHP
		if(isset($_POST['kaydet']))
		{	
			$urunadi = addslashes($_POST['urunadi']);
			$fiyat = $_POST['fiyat'];
			$listefiyati = $_POST['listefiyati'];
			$isbn = $_POST['isbn'];
			$ebat = $_POST['ebat'];
			$sayfasayisi = $_POST['sayfasayisi'];
			$basimyili = $_POST['basimyili'];
			$baskisayisi = $_POST['baskisayisi'];
			$aciklama = addslashes($_POST['aciklama']);
			$vitrin = $_POST['vitrin'];
			$stok = $_POST['stok'];
			$url = $_POST['url'];
			$kategori = $_POST['kategori'];
			$durumaa = $_POST["durumaa"];
			$ceviren = $_POST["ceviren"];
			$ilkeditor = $_POST["ilkeditor"];
			$editor = $_POST["editor"];
			$yazar = $_POST["yazar"];
			
			include('dist/functions/seflink.php');
			$seflink = duzenle($urunadi);

			if($_POST['vitrin']==1)	$vtrn=1;
			if($_POST['stok']==1)	$stk=1;	else $stk=0;
			
			$resim__1 = $_FILES["gorsel"];
  			if ($resim__1 =="") {}
			else
			{
				include_once('dist/functions/class.upload.php');
				if (isset($_FILES['gorsel']))
				{
					$upload = new upload($_FILES['gorsel']);
					if ($upload->uploaded)
					{
						$rand=rand(0,999999);
						$upload->file_new_name_body = $rand;
						$upload->process('../img/urunler');
				
						if ($upload->processed)
						{
							$resim1 = "$upload->file_dst_name";
							$upload->clean();
							
							
							//Simple Image ile Yeniden Boyutlandırma ve Kaydetme
							include_once('dist/functions/simpleimage.php');
							$yeniden = new SimpleImage();
							$yeniden->load('../img/urunler/'.$rand.'.jpg');
							$yeniden->resize(260,390);
							$yeniden->save('../img/urunler/260x390/'.$rand.'.jpg');
							
							mysql_query(" UPDATE urunler SET urunadi='$urunadi', yazar='$yazar', ilkeditor='$ilkeditor' , fiyat='$fiyat',listefiyati='$listefiyati',gorsel='$resim1',isbn='$isbn',ebat='$ebat',sayfasayisi='$sayfasayisi',basimyili='$basimyili',baskisayisi='$baskisayisi',aciklama='$aciklama',vitrin='".round($vtrn)."',stok='$stk',url='$url',seflink='$seflink',durumu = '".$_POST["durumaa"]."',kategori='$kategori',ceviren='$ceviren',editor='$editor' WHERE id='$getid' ") or die(mysql_error());
							
						}
						else
						{
							echo 'Image Upload Error: '.$upload->error;
						}
			}
			else
			{

				mysql_query(" UPDATE urunler SET urunadi='$urunadi',yazar='$yazar',ilkeditor='$ilkeditor' , fiyat='$fiyat',listefiyati='$listefiyati',isbn='$isbn',ebat='$ebat',sayfasayisi='$sayfasayisi',basimyili='$basimyili',baskisayisi='$baskisayisi',aciklama='$aciklama',vitrin='".round($vtrn)."',stok='$stk',url='$url',seflink='$seflink',durumu = '".$_POST["durumaa"]."',kategori='$kategori',ceviren='$ceviren',editor='$editor' WHERE id='$getid' ") or die(mysql_error());
				
			}}}
			
			echo "<meta http-equiv=refresh content=0;URL=dashboard.php?p=urunler ";
			
	  	}
		?>
		
		
        <div class="box-footer">
            <button type="submit" name="kaydet" class="btn btn-primary">Ürünü Kaydet</button>
        </div>
	</form>
    </section>
	
<!-- JavaScript Import -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="https://cdn.ckeditor.com/4.5.7/standard/ckeditor.js"></script>
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script>
  $(function () {
    CKEDITOR.replace('editor1');
    $(".textarea").wysihtml5();
  });
</script>