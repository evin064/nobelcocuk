<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	$getid = $_GET['id'];
	$kategori_query = mysql_query(" SELECT * FROM kategoriler WHERE kategori_id = '$getid' ");
	$getkategori = mysql_fetch_array($kategori_query);
?>

	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Kategori Düzenle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
		<li><a href="dashboard.php?p=kategoriler">Kategoriler</a></li>
        <li class="active">Kategori Düzenle</li>
      </ol>
    </section>

    <!-- Kategori Düzenle -->
    <section class="content">
	<form name="kategoriduzenle" method="POST" >  
	
      <div class="row">
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen  Kategori bilgilerini eksiksiz girin.</h3>
            </div>

            <form role="form">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Kategori Adı</label>
                  <input type="text" name="kategori" class="form-control" value="<?PHP echo $getkategori['kategori_adi']; ?>">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Sıra</label>
                  <input type="text" name="sira" class="form-control" value="<?PHP echo $getkategori['kategori_sira']; ?>">
                </div>
				
				
				<?PHP
				if(isset($_POST['guncelle']))
				{
					$kategori = $_POST['kategori'];
					$sira = $_POST['sira'];
				
					mysql_query(" UPDATE kategoriler SET kategori_adi='$kategori',kategori_sira='$sira' WHERE kategori_id='$getid' ");		
					echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
					echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=kategoriler ";
				}
		?>

              <div class="box-footer">
                <button type="submit" name="guncelle" class="btn btn-primary">Değişiklikleri Kaydet</button>
              </div>
            </form>
          </div>


        </div>
      </div>
	  
	</form>  
    </section>