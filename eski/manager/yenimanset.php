<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Yeni Manşet</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=mansetler">Manşetler</a></li>
		<li class="active">Yeni Manşet</li>
      </ol>
    </section>

    <!-- Yeni Manşet -->
    <section class="content">
      <div class="row">
	  
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen yeni manşet bilgilerini eksiksiz girin.</h3>
            </div>

			
            <form name="mansetform" method="POST" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Başlık</label>
                  <input type="text" name="baslik" class="form-control" placeholder="Başlık (30 karakter)" maxlength="30">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Alt Başlık</label>
                  <input type="text" name="altbaslik" class="form-control" placeholder="Alt Başlık (20 karakter)" maxlength="20">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Kısa Açıklama (max. 50 karakter)</label>
                  <input type="text" name="aciklama" class="form-control" placeholder="Kısa Açıklama (50 karakter)" maxlength="50">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Url</label>
                  <input type="text" name="url" class="form-control" placeholder="Url">
                </div>
                <div class="form-group">
                  <label for="exampleInputFile">Görsel Yükleme</label>
                  <input type="file" name="gorsel">

                  <p class="help-block">Önerilen Boyut: 1920 x 500 pixel.</p>
                </div>
              </div>
			  
			  
			  <?PHP
				if(isset($_POST['kaydet']))
				{
					$url = $_POST['url'];
					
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
								$upload->process('../img/slider');
						
								if ($upload->processed)
								{
									$resim1 = "$upload->file_dst_name";
									$upload->clean();
								}
								else
								{
									echo 'Image Upload Error: '.$upload->error;
								}
					}else { }}}
			
					
					mysql_query(" INSERT INTO manset(url,gorsel,baslik,alt_baslik,aciklama) VALUES('$url','$resim1','".$_POST["baslik"]."','".$_POST["altbaslik"]."','".$_POST["aciklama"]."') ");
					echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Kaydediliyor. Lütfen bekleyin...</div>');
					echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=mansetler ";');
				}
			  ?>
			  
			  

              <div class="box-footer">
                <button type="submit" name="kaydet" class="btn btn-primary">Kaydet</button>
              </div>
            </form>
			
          </div>


        </div>

      </div>

    </section>
