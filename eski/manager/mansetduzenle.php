<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	$getid = $_GET['id'];
	$get_result = mysql_fetch_array(mysql_query(" SELECT * FROM manset WHERE id = '$getid' "));
?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Manşet Düzenle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=mansetler">Manşetler</a></li>
		<li class="active">Manşet Düzenle</li>
      </ol>
    </section>

    <!-- Manşet Düzenle -->
    <section class="content">
      <div class="row">
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen düzenlenecek manşetin bilgilerini eksiksiz girin.</h3>
            </div>

            <form name="mansetform" method="POST" enctype="multipart/form-data">
			
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Başlık</label>
                  <input type="text" name="baslik" class="form-control" value="<?php echo $get_result['baslik']; ?>" maxlength="30">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Alt Başlık</label>
                  <input type="text" name="altbaslik" class="form-control" value="<?php echo $get_result['alt_baslik']; ?>" maxlength="20">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Kısa Açıklama (max. 50 karakter)</label>
                  <input type="text" name="aciklama" class="form-control" value="<?php echo $get_result['aciklama']; ?>" maxlength="50">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Url</label>
                  <input type="text" name="url" class="form-control" value="<?php echo $get_result['url']; ?>">
                </div>
				<div class="form-group">
                  <label for="exampleInputFile">Önceden Yüklenmiş Görsel</label>
                  <p><img src="../img/slider/<?php echo $get_result['gorsel']; ?>" width="170" height="60"></p>
                  <p class="help-block">Önceden yüklenmiş görseli değiştirmek isterseniz aşağıdaki yükleme alanından yeni bir görsel yükleyin.
									<br>Görsel aynı kalacaksa, aşağıdaki alana müdahele etmeden 'Değişiklikleri Kaydet' butonuna tıklayın.</p>
                </div>
                <div class="form-group">
                  <label for="exampleInputFile">Görsel Değiştirme</label>
                  <input type="file" name="gorsel">
                  <p class="help-block">Önerilen Boyut 1920 x 500 px</p>
                </div>
              </div>
			  
			  
			  <?PHP
				if(isset($_POST['guncelle']))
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
			
					if($resim1=="")
					{	
						mysql_query(" UPDATE manset SET url='$url', baslik = '".$_POST["baslik"]."',alt_baslik = '".$_POST["altbaslik"]."',aciklama = '".$_POST["aciklama"]."' WHERE id='$getid' ");
						echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
						echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=mansetler ";
					}
					else
					{
						mysql_query(" UPDATE manset SET baslik='$baslik',url='$url',gorsel='$resim1', alt_baslik = '".$_POST["altbaslik"]."',aciklama = '".$_POST["aciklama"]."' WHERE id='$getid' ");
						echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
						echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=mansetler ";
					}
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
