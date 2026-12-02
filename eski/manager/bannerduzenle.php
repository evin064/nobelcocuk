<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Banner Düzenle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
		<li class="active">Banner Düzenle</li>
      </ol>
    </section>

    <!-- Manşet Düzenle -->
    <section class="content">
      <div class="row">
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen görselin 1060 px genişliğinde olmasına dikkat edin.</h3>
            </div>

            <form name="mansetform" method="POST" enctype="multipart/form-data">
			
              <div class="box-body">
			  
				<div class="form-group">
                  <label for="exampleInputEmail1">Url</label>
                  <input type="text" name="urlx" class="form-control" placeholder="Url">
                </div>
			  
				<div class="form-group">
                  <label for="exampleInputFile">Önceden Yüklenmiş Görsel</label>
                  <p><img src="../img/banner/banner.jpg" width="170" height="60"></p>
                  <p class="help-block">Önceden yüklenmiş görseli değiştirmek isterseniz aşağıdaki yükleme alanından yeni bir görsel yükleyin.
									<br>Görsel aynı kalacaksa, aşağıdaki alana müdahele etmeden 'Değişiklikleri Kaydet' butonuna tıklayın.</p>
                </div>
                <div class="form-group">
                  <label for="exampleInputFile">Görsel Değiştirme</label>
                  <input type="file" name="gorsel">
                  <p class="help-block">Önerilen Boyut 1060 x  ∞ px</p>
                </div>
              </div>
			  
			  
			  <?PHP
				if(isset($_POST['guncelle']))
				{
					$urlx = $_POST['urlx'];
			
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
								unlink("../img/banner/banner.jpg");
								$upload->file_new_name_body = "banner";
								$upload->process('../img/banner');
						
								if ($upload->processed)
								{
									$resim1 = "$upload->file_dst_name";
									$upload->clean();
									mysql_query(" UPDATE banner SET gorsel = '$resim1' WHERE id= 1");
								}
								else
								{
									echo 'Image Upload Error: '.$upload->error;
								}
					}else { }}}			
					
					mysql_query(" UPDATE banner SET url='$urlx' WHERE id= 1");
					echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
					echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=bannerduzenle ";
					
				}
			  ?>
			  

              <div class="box-footer">
                <button type="submit" name="guncelle" class="btn btn-primary">Değişiklikleri Kaydet</button>
              </div>
            </form>
          </div>


        </div>
		
      </div>

    </section>
