<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Yeni Kategori Ekle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
		<li><a href="dashboard.php?p=kategoriler">Kategoriler</a></li>
        <li class="active">Yeni Kategori</li>
      </ol>
    </section>

    <!-- Yeni Kategori -->
    <section class="content">
	<form name="kategoriekle" method="POST" >  
	
      <div class="row">
        <div class="col-md-6">

          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen Yeni Kategori bilgilerini eksiksiz girin.</h3>
            </div>

            <form role="form">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Kategori Adı</label>
                  <input type="text" name="kategori" class="form-control" placeholder="Kategori Adı">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Sıra</label>
                  <input type="text" name="sira" class="form-control" placeholder="Kategori Sırası">
                </div>
				
				<?PHP
				if(isset($_POST['kaydet']))
				{
					$kategori = $_POST['kategori'];
					$sira = $_POST['sira'];
					include('dist/functions/seflink.php');
					$seflink = duzenle($kategori);

					mysql_query(" INSERT INTO kategoriler(kategori_adi,kategori_sira,seflink) VALUES('$kategori','$sira','$seflink') ");
					echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Kaydediliyor. Lütfen bekleyin...</div>');
					echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=kategoriler ";
				}
		?>

              <div class="box-footer">
                <button type="submit" name="kaydet" class="btn btn-primary">Kaydet</button>
              </div>
            </form>
          </div>


        </div>
      </div>
	</form>  
    </section>
