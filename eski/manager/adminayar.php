<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Admin Ayarları</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Admin Ayarları</li>
      </ol>
    </section>

    <!-- Admin Şifre Değiştirme -->
    <section class="content">
	<form name="metaform" method="POST">

      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Admin Şifresi Değiştirme</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
        </div>
		
        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Yeni Şifre</label>
                  <input type="text" name="sifre" class="form-control">
              </div>              
              <div class="form-group">
                <label for="exampleInputEmail1">Yeni Şifre Tekrar</label>
                  <input type="text" name="sifretekrar" class="form-control">
              </div>
            </div>		
          </div>

		  
		  <?PHP
			if(isset($_POST['sifrekaydet']))
			{
				$sifre = md5($_POST['sifre']);
				$sifretekrar = md5($_POST['sifretekrar']);
				
				if($sifre != $sifretekrar)
				{
					echo ('<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Hata! Şifreler uyuşmuyor.</div>');
				}
				else
				{
					mysql_query(" UPDATE users SET password='$sifre' WHERE id = 1 ");
					echo ('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydedildi. Çıkış Yapılıyor. Lütfen Bekleyin...</div>');
					echo('<meta http-equiv=refresh content=3;URL=oturumukapat.php ";');
				}
			}
		  ?>
		  
        </div>
		
		<div class="box-footer">
            <button type="submit" name="sifrekaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	</form>
    </section>
